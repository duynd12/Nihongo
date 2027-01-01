<?php

declare(strict_types=1);

namespace App\Domain\Speech;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Client for a local VOICEVOX engine (see docker-compose.yml, profile "audio").
 * The voices may be used commercially as long as they are credited where users can see it:
 * keep CREDIT on the public pages. https://zunko.jp/con_ongen_kiyaku.html
 */
final class Voicevox
{
    public const string CREDIT = 'VOICEVOX:四国めたん, VOICEVOX:九州そら';

    /** Style ids: the main voice, and a second one for replies in short dialogues. */
    public const int METAN = 2;

    public const int SORA = 16;

    /**
     * How the engine would read the text: accent phrases, each with its morae and accent.
     *
     * @return array<string, mixed>
     */
    public function query(string $text, int $speaker): array
    {
        return (array) $this->http()
            ->withQueryParameters(['text' => $text, 'speaker' => $speaker])
            ->post('/audio_query')->throw()->json();
    }

    /**
     * @param  array<string, mixed>  $query
     * @return string WAV bytes (24 kHz mono, 16 bit)
     */
    public function synthesize(array $query, int $speaker, float $speed): string
    {
        return $this->http()
            ->withQueryParameters(['speaker' => $speaker])
            ->post('/synthesis', [
                ...$query,
                'speedScale' => $speed,
                'prePhonemeLength' => 0.15,
                'postPhonemeLength' => 0.25,
                'outputSamplingRate' => 24000,
                'outputStereo' => false,
            ])->throw()->body();
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl((string) config('services.voicevox.url'))->asJson()->timeout(120)->retry(3, 500);
    }
}
