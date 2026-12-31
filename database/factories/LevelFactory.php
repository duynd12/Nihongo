<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Level;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Level> */
class LevelFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Level::class;

    public function definition(): array
    {
        $code = 'N'.fake()->unique()->numberBetween(1, 99);

        return [
            'course_id' => Course::factory(),
            'code' => $code,
            'slug' => strtolower($code),
            'title_vi' => "Trình độ {$code}",
            'description_vi' => fake()->sentence(),
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }
}
