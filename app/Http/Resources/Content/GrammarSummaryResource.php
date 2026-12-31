<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Grammar\Models\GrammarPoint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin GrammarPoint */
class GrammarSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title_vi' => $this->title_vi,
            'structure_ja' => $this->structure_ja,
            'romaji' => $this->romaji,
            'meaning_vi' => $this->meaning_vi,
            'url' => route('grammar.show', $this->slug),
            'level_code' => $this->whenLoaded('level', fn () => $this->level->code),
            'lesson_number' => $this->whenLoaded('lesson', fn () => $this->lesson?->number),
        ];
    }
}
