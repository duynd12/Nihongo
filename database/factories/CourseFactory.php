<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Course;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Course> */
class CourseFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'title_vi' => 'Khoá học '.fake()->unique()->lexify('??????'),
            'description_vi' => fake()->sentence(),
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }
}
