<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarPoint;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GrammarPoint> */
class GrammarPointFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = GrammarPoint::class;

    public function definition(): array
    {
        return [
            'level_id' => fn (array $attributes) => isset($attributes['lesson_id'])
                ? Lesson::query()->whereKey($attributes['lesson_id'])->value('level_id')
                : Lesson::factory()->create()->level_id,
            'slug' => fake()->unique()->slug(3),
            'title_vi' => 'Mẫu '.fake()->unique()->word(),
            'structure_ja' => 'N は N です',
            'reading_hiragana' => 'N は N です',
            'romaji' => 'N wa N desu',
            'meaning_vi' => 'N là N',
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }

    public function forLesson(Lesson $lesson): static
    {
        return $this->state(fn () => ['lesson_id' => $lesson->id, 'level_id' => $lesson->level_id]);
    }

    /** Writes every teaching section (required and optional). */
    public function withAllSections(): static
    {
        return $this->afterCreating(function (GrammarPoint $grammar) {
            foreach (GrammarSectionKey::cases() as $key) {
                $grammar->sections()->create([
                    'section_key' => $key,
                    'body_md' => "Nội dung mục {$key->value}.",
                ]);
            }
        });
    }
}
