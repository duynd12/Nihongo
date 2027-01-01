<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Kanji> */
class KanjiFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = Kanji::class;

    public function definition(): array
    {
        return [
            'level_id' => Level::factory(),
            'slug' => fake()->unique()->slug(2),
            'character' => mb_chr(fake()->unique()->numberBetween(0x4E00, 0x9000)),
            'han_viet' => 'Nhật',
            'meaning_vi' => 'mặt trời',
            'on_readings' => 'ニチ',
            'kun_readings' => 'ひ',
            'stroke_count' => 4,
            'topic' => KanjiTopic::Time,
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }
}
