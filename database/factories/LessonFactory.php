<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Lesson> */
class LessonFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Lesson::class;

    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 500);

        return [
            'level_id' => Level::factory(),
            'number' => $number,
            'slug' => "bai-{$number}-".fake()->unique()->lexify('????'),
            'title_vi' => "Bài {$number}",
            'summary_vi' => fake()->sentence(),
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => $number,
        ];
    }
}
