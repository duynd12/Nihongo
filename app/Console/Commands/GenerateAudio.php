<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Models\GrammarExample;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Speech\SpeechMaker;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Domain\Vocabulary\Models\VocabularyExample;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;

/**
 * Gives every word and example sentence of a level a recording, and words a pitch accent.
 * Only fills gaps: audio or accents set in the CMS are kept. Safe to run again, e.g. after
 * the content seeders, which recreate example rows.
 */
final class GenerateAudio extends Command
{
    protected $signature = 'audio:generate {level : Level slug, e.g. n5} {--only= : words or sentences} {--limit= : At most this many of each kind}';

    protected $description = 'Generate missing audio for words and example sentences with VOICEVOX';

    public function handle(SpeechMaker $speech): int
    {
        $level = Level::query()->where('slug', $this->argument('level'))->first();
        if ($level === null) {
            $this->error('Unknown level.');

            return self::FAILURE;
        }

        $failed = [];
        $limit = $this->option('limit') === null ? null : (int) $this->option('limit');

        $only = $this->option('only');

        $words = $only === 'sentences' ? collect() : Vocabulary::query()->where('level_id', $level->id)
            ->where(fn (Builder $q) => $q->whereNull('audio_asset_id')->orWhereNull('pitch_accent'))
            ->orderBy('id')->limit($limit ?? PHP_INT_MAX)->get();
        $this->withProgressBar($words, function (Vocabulary $word) use ($speech, &$failed): void {
            $audio = $word->audio_asset_id ?? $speech->word($word)?->id;
            if ($audio === null) {
                $failed[] = $word->headword().' ('.$word->kana().')';
            }
            // Query builder on purpose: no model events, the cache is flushed once at the end.
            Vocabulary::query()->whereKey($word->id)->toBase()->update([
                'audio_asset_id' => $audio,
                'pitch_accent' => $word->pitch_accent ?? $speech->pitchAccent($word),
            ]);
        });
        $this->newLine();

        $examples = $only === 'words' ? [] : [
            VocabularyExample::query()->whereIn('vocabulary_id', Vocabulary::query()->where('level_id', $level->id)->select('id')),
            GrammarExample::query()->whereIn('grammar_point_id', $level->grammarPoints()->select('id')),
        ];
        foreach ($examples as $query) {
            $rows = $query->whereNull('audio_asset_id')->orderBy('id')->limit($limit ?? PHP_INT_MAX)->get();
            $this->withProgressBar($rows, function (VocabularyExample|GrammarExample $example) use ($speech, &$failed): void {
                $audio = $speech->sentence($example->sentence_ja);
                if ($audio === null) {
                    $failed[] = $example->sentence_ja;

                    return;
                }
                $example->newQuery()->whereKey($example->id)->toBase()->update(['audio_asset_id' => $audio->id]);
            });
            $this->newLine();
        }

        ContentCache::flush();

        foreach ($failed as $text) {
            $this->warn("No audio (the engine reads it differently from us): {$text}");
        }
        $this->info(sprintf('Done. %d left without audio.', count($failed)));

        return self::SUCCESS;
    }
}
