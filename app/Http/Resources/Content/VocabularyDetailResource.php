<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Vocabulary\Models\Vocabulary;
use App\Domain\Vocabulary\Models\VocabularyExample;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Expects: examples, relatedWords (already filtered to public ones), level, lesson.
 *
 * @mixin Vocabulary
 */
class VocabularyDetailResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $lesson = $this->lesson !== null && $this->lesson->isPublished() ? $this->lesson : null;

        return [
            ...VocabularySummaryResource::make($this->resource)->resolve(),
            'verb_group' => $this->verb_group?->value,
            'verb_group_label' => $this->verb_group?->label(),
            'pitch_accent' => $this->pitch_accent,
            'note_vi' => $this->note_vi,
            'audio' => $this->publicAudio(),
            'image' => $this->relationLoaded('image') ? $this->image?->toPublicArray() : null,
            'level' => ['code' => $this->level->code, 'url' => route('levels.show', $this->level->slug)],
            'lesson' => $lesson === null ? null : [
                'number' => $lesson->number,
                'title_vi' => $lesson->title_vi,
                'url' => route('lessons.show', [$this->level->slug, $lesson->number]),
            ],
            'examples' => $this->examples->map(fn (VocabularyExample $e) => [
                'sentence_ja' => $e->sentence_ja,
                'romaji' => $e->romaji,
                'translation_vi' => $e->translation_vi,
                'audio' => $e->publicAudio(),
            ])->values(),
            'related' => $this->relatedWords->map(fn (Vocabulary $word) => [
                ...VocabularySummaryResource::make($word)->resolve(),
                'relation' => $word->getRelationValue('pivot')?->getAttribute('type'),
            ])->values(),
        ];
    }
}
