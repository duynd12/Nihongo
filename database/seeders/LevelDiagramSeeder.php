<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Loads one level's diagrams and comparison pages from database/content/{level}/diagrams.php
 * and comparisons.php. Every definition is validated first, as in the CMS. Idempotent.
 * LOCAL development only, and unreviewed, like LevelCurriculumSeeder (which must run first).
 */
abstract class LevelDiagramSeeder extends Seeder
{
    public const string LEVEL = '';

    public function run(DiagramValidator $validator): void
    {
        DB::transaction(function () use ($validator): void {
            foreach (static::diagrams() as $slug => $diagrams) {
                $grammar = $this->grammar($slug);
                $grammar->diagrams()->delete();

                foreach ($diagrams as $i => [$type, $title, $caption, $definition]) {
                    $type = DiagramType::from($type);
                    $validator->assertValid($type, $definition);
                    $grammar->diagrams()->create([
                        'type' => $type, 'title_vi' => $title, 'caption_vi' => $caption,
                        'definition' => $definition, 'sort_order' => $i + 1,
                    ]);
                }
            }

            foreach (static::comparisons() as $i => $row) {
                $this->comparison($validator, $row, $i + 1);
            }
        });
    }

    /** @return array<string, list<array{0: string, 1: string, 2: ?string, 3: array<string, mixed>}>> */
    public static function diagrams(): array
    {
        return require database_path('content/'.static::LEVEL.'/diagrams.php');
    }

    /** @return list<array<string, mixed>> */
    public static function comparisons(): array
    {
        return require database_path('content/'.static::LEVEL.'/comparisons.php');
    }

    /** @param  array<string, mixed>  $row */
    private function comparison(DiagramValidator $validator, array $row, int $order): void
    {
        $ids = array_keys($row['items']);
        $grammar = array_map(fn (array $item) => $this->grammar($item[0]), array_values($row['items']));
        $definition = [
            'items' => array_map(fn (int|string $id) => [
                'id' => $id, 'label_ja' => $row['items'][$id][1], 'label_vi' => $row['items'][$id][2], 'grammar_slug' => $row['items'][$id][0],
            ], $ids),
            'dimensions' => array_map(fn (array $d) => [
                'id' => $d[0], 'label_vi' => $d[1], 'values' => array_combine($ids, $d[2]),
            ], $row['rows']),
            'examples' => array_map(fn (array $e) => ['item' => $e[0], 'ja' => $e[1], 'vi' => $e[2]], $row['examples']),
        ];
        $validator->assertValid(DiagramType::Comparison, $definition);

        $comparison = GrammarComparison::query()->withTrashed()->firstOrNew(['slug' => $row['slug']]);
        $comparison->fill([
            'level_id' => $grammar[0]->level_id,
            'title_vi' => $row['title_vi'],
            'summary_vi' => $row['summary_vi'],
            'body_md' => $row['body_md'],
            'definition' => $definition,
            'sort_order' => $order,
        ]);
        $comparison->markPublished();
        $comparison->deleted_at = null;
        $comparison->save();

        $sync = [];
        foreach ($grammar as $i => $point) {
            $sync[$point->id] = ['sort_order' => $i + 1];
        }
        $comparison->grammarPoints()->sync($sync);
    }

    private function grammar(string $slug): GrammarPoint
    {
        return GrammarPoint::query()->where('slug', $slug)->first()
            ?? throw new RuntimeException("Unknown grammar [{$slug}] in the ".static::LEVEL.' diagrams.');
    }
}
