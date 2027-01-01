<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Kanji\Models\Kanji;
use App\Domain\Kanji\Models\KanjiWord;
use App\Domain\Shared\Markdown\SafeMarkdown;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Expects: level, words.
 *
 * @mixin Kanji
 */
class KanjiDetailResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            ...KanjiSummaryResource::make($this->resource)->resolve(),
            'on_readings' => $this->readings($this->on_readings),
            'kun_readings' => $this->readings($this->kun_readings),
            'stroke_count' => $this->stroke_count,
            'topic_label' => $this->topic->label(),
            'mnemonic_html' => blank($this->mnemonic_vi) ? null : app(SafeMarkdown::class)->toHtml((string) $this->mnemonic_vi),
            'note_vi' => $this->note_vi,
            'level' => ['code' => $this->level->code, 'url' => route('levels.show', $this->level->slug)],
            'words' => $this->words->map(fn (KanjiWord $word) => $word->only(['word_ja', 'romaji', 'meaning_vi']))->values(),
        ];
    }

    /** @return list<string> */
    private function readings(?string $readings): array
    {
        return $readings === null || $readings === '' ? [] : explode('、', $readings);
    }
}
