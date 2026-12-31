<?php

namespace Database\Factories;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use Database\Factories\Concerns\HasContentStatusStates;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GrammarComparison> */
class GrammarComparisonFactory extends Factory
{
    use HasContentStatusStates;

    protected $model = GrammarComparison::class;

    public function definition(): array
    {
        return [
            'level_id' => Level::factory(),
            'slug' => fake()->unique()->slug(3),
            'title_vi' => 'So sánh '.fake()->unique()->word(),
            'summary_vi' => 'Khác nhau ở đâu?',
            'definition' => [
                'items' => [
                    ['id' => 'a', 'label_ja' => 'A', 'label_vi' => 'Mẫu A'],
                    ['id' => 'b', 'label_ja' => 'B', 'label_vi' => 'Mẫu B'],
                ],
                'dimensions' => [
                    ['id' => 'meaning', 'label_vi' => 'Nghĩa', 'values' => ['a' => 'Nghĩa A', 'b' => 'Nghĩa B']],
                ],
            ],
            'status' => ContentStatus::Published,
            'published_at' => now()->subDay(),
            'sort_order' => 0,
        ];
    }

    /**
     * Compare the given grammar points: attaches them and writes a matching definition.
     */
    public function comparing(GrammarPoint ...$points): static
    {
        return $this->state(function () use ($points) {
            $items = [];
            $values = [];
            foreach (array_values($points) as $i => $point) {
                $id = 'item_'.($i + 1);
                $items[] = ['id' => $id, 'label_ja' => $point->structure_ja, 'label_vi' => $point->title_vi, 'grammar_slug' => $point->slug];
                $values[$id] = $point->meaning_vi;
            }

            return [
                'level_id' => $points[0]->level_id,
                'definition' => ['items' => $items, 'dimensions' => [['id' => 'meaning', 'label_vi' => 'Nghĩa', 'values' => $values]]],
            ];
        })->afterCreating(function (GrammarComparison $comparison) use ($points) {
            foreach (array_values($points) as $i => $point) {
                $comparison->grammarPoints()->attach($point->id, ['sort_order' => $i + 1]);
            }
        });
    }
}
