<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vocabulary> */
class VocabularyFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Vocabulary::class;

    public function definition(): array
    {
        return [
            'level_id' => fn (array $attributes) => isset($attributes['lesson_id'])
                ? Lesson::query()->whereKey($attributes['lesson_id'])->value('level_id')
                : Lesson::factory()->create()->level_id,
            'slug' => fake()->unique()->slug(2),
            'kanji' => null,
            'hiragana' => 'ことば',
            'katakana' => null,
            'romaji' => 'kotoba',
            'meaning_vi' => 'từ ngữ',
            'word_type' => WordType::Noun,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }

    public function forLesson(Lesson $lesson): static
    {
        return $this->state(fn () => ['lesson_id' => $lesson->id, 'level_id' => $lesson->level_id]);
    }
}
