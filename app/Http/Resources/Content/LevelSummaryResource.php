<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Curriculum\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Level */
class LevelSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'code' => $this->code,
            'slug' => $this->slug,
            'title_vi' => $this->title_vi,
            'description_vi' => $this->description_vi,
            'url' => route('levels.show', $this->slug),
            'lessons_count' => $this->whenCounted('lessons'),
            'grammar_points_count' => $this->whenCounted('grammarPoints'),
            'vocabulary_count' => $this->whenCounted('vocabulary'),
            'kanji_count' => $this->whenCounted('kanji'),
        ];
    }
}
