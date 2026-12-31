<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Curriculum\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Lesson */
class LessonSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'number' => $this->number,
            'slug' => $this->slug,
            'title_ja' => $this->title_ja,
            'title_vi' => $this->title_vi,
            'summary_vi' => $this->summary_vi,
            'url' => route('lessons.show', [$this->level->slug, $this->number]),
            'grammar_points_count' => $this->whenCounted('grammarPoints'),
            'vocabulary_count' => $this->whenCounted('vocabulary'),
        ];
    }
}
