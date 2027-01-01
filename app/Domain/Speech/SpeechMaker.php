<?php

declare(strict_types=1);

namespace App\Domain\Speech;

use App\Domain\Media\Enums\MediaKind;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Media\Upload\MediaUploader;
use App\Domain\Shared\Furigana\FuriganaParser;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

/**
 * Makes MP3 speech for words and example sentences. The engine guesses how kanji are
 * read, so every text is checked against our own reading first; a wrong reading is never
 * saved. Kanji are preferred over kana because they give the engine the right accent.
 */
final class SpeechMaker
{
    /** Part of the key: raise it to make every file again after changing how speech is made. */
    private const string VERSION = 'v1';

    private const float WORD_SPEED = 0.9;

    private const float SENTENCE_SPEED = 0.95;

    public function __construct(private readonly Voicevox $engine, private readonly FuriganaParser $furigana) {}

    /** @return MediaAsset|null null when the engine cannot read the word correctly */
    public function word(Vocabulary $word): ?MediaAsset
    {
        $kana = $this->clean($word->kana());
        $written = $this->clean($word->kanji ?? $word->kana());

        return $this->remember("word|{$written}|{$kana}", $word->headword(), function () use ($written, $kana) {
            $query = $this->readAs([$written, $kana], $kana, Voicevox::METAN);

            return $query === null ? null : [$this->engine->synthesize($query, Voicevox::METAN, self::WORD_SPEED)];
        });
    }

    /** A "question …answer" example is read by two voices, one for each speaker. */
    public function sentence(string $markup): ?MediaAsset
    {
        // Foreign words quoted in a sentence would be read as nonsense.
        if (preg_match('/\p{Latin}{2,}/u', (string) preg_replace('/\b[A-Z]{2,4}\b/', '', $markup)) === 1) {
            return null;
        }

        return $this->remember("sentence|{$markup}", $this->furigana->plainText($markup), function () use ($markup) {
            $wavs = [];
            foreach (preg_split('/(?<=[。？！])\s*…\s*/u', $markup) ?: [] as $turn => $line) {
                $speaker = $turn % 2 === 0 ? Voicevox::METAN : Voicevox::SORA;
                $query = $this->readLine($line, $speaker);
                if ($query === null) {
                    return null;
                }
                $wavs[] = $this->engine->synthesize($query, $speaker, self::SENTENCE_SPEED);
            }

            return $wavs;
        });
    }

    /**
     * Accent position in the usual notation: 0 = no drop, n = pitch drops after mora n.
     * Null when unknown. The engine alone cannot tell "no drop" from "drops after the last
     * mora", so nouns are asked again with が behind them.
     */
    public function pitchAccent(Vocabulary $word): ?string
    {
        // Set phrases have sentence intonation, not one word accent, and the engine guesses them badly.
        if ($word->word_type === WordType::Expression) {
            return null;
        }

        $kana = $this->clean($word->kana());
        $written = $this->clean($word->kanji ?? $word->kana());
        $query = $this->readAs([$written, $kana], $kana, Voicevox::METAN, $text);
        $phrases = $query['accent_phrases'] ?? [];
        if (count($phrases) !== 1 || str_contains($word->headword(), '～')) {
            return null;
        }

        $morae = count($phrases[0]['moras']);
        $accent = (int) $phrases[0]['accent'];
        if ($morae !== Kana::morae($kana)) {
            return null;
        }
        if ($accent < $morae) {
            return (string) $accent;
        }
        if ($word->word_type !== WordType::Noun) {
            return '0';
        }

        $withParticle = $this->engine->query($text.'が', Voicevox::METAN)['accent_phrases'] ?? [];
        if (count($withParticle) !== 1) {
            return null;
        }

        return (int) $withParticle[0]['accent'] === $morae ? (string) $morae : '0';
    }

    /**
     * The first spelling the engine reads the way we do.
     *
     * @param  list<string>  $spellings
     *
     * @param-out string $used
     *
     * @return array<string, mixed>|null
     */
    private function readAs(array $spellings, string $reading, int $speaker, ?string &$used = ''): ?array
    {
        foreach (array_unique($spellings) as $spelling) {
            $used = $spelling;
            $query = $this->engine->query($spelling, $speaker);
            if ($this->heard($query) === Kana::sound($reading) || $this->matchesAroundNumbers($this->heard($query), $reading)) {
                return $query;
            }
        }

        $used = '';

        return null;
    }

    /**
     * Reads a sentence with its kanji; where the engine misreads one, that word alone is
     * given in kana so the rest keeps its natural accent.
     *
     * @return array<string, mixed>|null
     */
    private function readLine(string $markup, int $speaker): ?array
    {
        $segments = $this->furigana->parse($markup);
        $target = Kana::sound($this->furigana->reading($markup));
        $inKana = [];
        $spell = fn (array $kana): string => $this->clean(implode('', array_map(
            fn (array $s, int $i) => isset($kana[$i]) ? (string) $s['reading'] : $s['text'],
            $segments, array_keys($segments),
        )));

        $query = $this->engine->query($spell([]), $speaker);
        $distance = levenshtein($this->heard($query), $target);
        if ($this->matchesAroundNumbers($this->heard($query), $this->furigana->reading($markup))) {
            return $query;
        }

        foreach ($segments as $i => $segment) {
            if ($distance === 0) {
                break;
            }
            if ($segment['reading'] === null) {
                continue;
            }
            $attempt = $this->engine->query($spell($inKana + [$i => true]), $speaker);
            if ($this->matchesAroundNumbers($this->heard($attempt), $this->furigana->reading($markup))) {
                return $attempt;
            }
            $attemptDistance = levenshtein($this->heard($attempt), $target);
            if ($attemptDistance < $distance) {
                $inKana[$i] = true;
                [$query, $distance] = [$attempt, $attemptDistance];
            }
        }

        return $distance === 0 ? $query : null;
    }

    /**
     * Digits and initials ("80", "IMC") carry no reading of ours, so the engine may say
     * anything there; everything around them must still match.
     */
    private function matchesAroundNumbers(string $heard, string $reading): bool
    {
        $known = preg_split('/[0-9０-９A-Z]+/u', $reading) ?: [];

        return count($known) > 1
            && preg_match('/^'.implode('.+', array_map(Kana::sound(...), $known)).'$/u', $heard) === 1;
    }

    /** @param  array<string, mixed>  $query */
    private function heard(array $query): string
    {
        $text = '';
        foreach ($query['accent_phrases'] ?? [] as $phrase) {
            foreach ($phrase['moras'] as $mora) {
                $text .= $mora['text'];
            }
        }

        return Kana::sound($text);
    }

    /** Drop placeholders (～, ［…］) and the spaces we put between words for learners. */
    private function clean(string $text): string
    {
        // Not trim(): it works on bytes and would cut kana in half.
        return (string) preg_replace(['/［[^］]*］|[～〜…\s　]/u', '/^、+|、+$/u'], '', $text);
    }

    /** @param  callable(): (list<string>|null)  $make  WAV files to join */
    private function remember(string $text, string $label, callable $make): ?MediaAsset
    {
        $key = hash('sha256', self::VERSION.'|'.$text);
        $existing = MediaAsset::query()->where('tts_key', $key)->first();
        if ($existing !== null) {
            return $existing;
        }

        $wavs = $make();
        if ($wavs === null) {
            return null;
        }

        [$wav, $milliseconds] = $this->join($wavs);
        $mp3 = Process::input($wav)->timeout(60)->run(['lame', '--quiet', '-m', 'm', '-b', '48', '-', '-'])->throw()->output();
        $checksum = hash('sha256', $mp3);
        $path = sprintf('media/audio/%s/%s.mp3', substr($checksum, 0, 2), $checksum);
        Storage::disk(MediaUploader::DISK)->put($path, $mp3);

        return MediaAsset::query()->firstOrCreate(['checksum_sha256' => $checksum], [
            'kind' => MediaKind::Audio,
            'disk' => MediaUploader::DISK,
            'path' => $path,
            'mime_type' => 'audio/mpeg',
            'size_bytes' => strlen($mp3),
            'duration_ms' => $milliseconds,
            'tts_key' => $key,
            'alt_vi' => mb_substr($label, 0, 255),
            'source' => Voicevox::CREDIT,
            'license' => 'Dùng được cho thương mại khi ghi nguồn VOICEVOX',
        ]);
    }

    /**
     * Joins WAV files of the same format with a short pause between them.
     *
     * @param  list<string>  $wavs
     * @return array{string, int} WAV bytes and length in milliseconds
     */
    private function join(array $wavs): array
    {
        // 24 kHz × 2 bytes: 0.35 s of silence.
        $samples = implode(str_repeat("\0", 16800), array_map(fn (string $wav) => substr($wav, 44), $wavs));
        $header = 'RIFF'.pack('V', 36 + strlen($samples)).'WAVEfmt '.pack('VvvVVvv', 16, 1, 1, 24000, 48000, 2, 16).'data'.pack('V', strlen($samples));

        return [$header.$samples, intdiv(strlen($samples), 48)];
    }
}
