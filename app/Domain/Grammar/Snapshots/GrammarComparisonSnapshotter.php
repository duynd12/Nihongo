<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Snapshots;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Shared\Cache\ContentCache;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * A comparison page (e.g. あげます・くれます・もらいます): the grammar points it compares,
 * in order, plus its comparison diagram and prose.
 *
 * @implements Snapshotter<GrammarComparison>
 */
final class GrammarComparisonSnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'slug', 'title_vi', 'summary_vi', 'body_md', 'definition',
        'sort_order', 'seo_title', 'seo_description',
    ];

    public function __construct(private readonly DiagramValidator $diagrams) {}

    public function snapshot(Model $model): array
    {
        $model->loadMissing('grammarPoints');

        return [
            ...SnapshotRules::only($model->only(self::FIELDS), self::FIELDS),
            'grammar_point_ids' => $model->grammarPoints->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
        ];
    }

    public function rules(?Model $model, array $input): array
    {
        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'slug' => ['required', 'string', 'max:160', 'regex:'.SnapshotRules::SLUG, Rule::unique('grammar_comparisons', 'slug')->ignore($model?->getKey())],
            'title_vi' => ['required', 'string', 'max:255'],
            'summary_vi' => ['required', 'string', 'max:500'],
            'body_md' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'grammar_point_ids' => ['required', 'array', 'min:2', 'max:4'],
            'grammar_point_ids.*' => ['required', 'integer', 'distinct', Rule::exists('grammar_points', 'id')],
            'definition' => ['required', 'array', $this->definitionRule($input)],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['definition'] = is_array($data['definition']) ? $data['definition'] : ['items' => [], 'dimensions' => []];

        return [
            ...$data,
            'grammar_point_ids' => array_values(array_map('intval', (array) ($validated['grammar_point_ids'] ?? []))),
        ];
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();

        $ids = array_values((array) ($snapshot['grammar_point_ids'] ?? []));
        $model->grammarPoints()->sync(collect($ids)->mapWithKeys(fn ($id, $index) => [$id => ['sort_order' => $index]])->all());
        $model->unsetRelations();

        // Pivot changes fire no model event, so the public cache is cleared here too.
        ContentCache::flush();
    }

    /**
     * The public page only appears when every compared grammar point is public, so
     * publishing earlier would publish nothing. Say so instead.
     */
    public function publishProblems(array $snapshot): array
    {
        return array_values(GrammarPoint::query()
            ->whereKey((array) ($snapshot['grammar_point_ids'] ?? []))
            ->where('status', '!=', ContentStatus::Published)
            ->pluck('structure_ja')
            ->map(fn (string $structure) => "Mẫu {$structure} chưa được xuất bản, nên trang so sánh sẽ chưa hiện.")
            ->all());
    }

    public function label(array $snapshot): string
    {
        return (string) ($snapshot['title_vi'] ?? '');
    }

    /**
     * Same schema and rules as the public renderer, plus: every column that links to
     * a grammar page must point at one of the grammar points attached to this comparison.
     *
     * @param  array<string, mixed>  $input
     */
    private function definitionRule(array $input): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($input): void {
            if (! is_array($value)) {
                return;
            }

            $result = $this->diagrams->validate(DiagramType::Comparison, $value);
            foreach (array_slice($result->errors, 0, 5) as $error) {
                $fail("Sơ đồ so sánh không hợp lệ ({$error->code}) tại {$error->path}: {$error->message}");
            }
            if (! $result->isValid()) {
                return;
            }

            $attached = GrammarPoint::query()
                ->whereKey(array_filter((array) ($input['grammar_point_ids'] ?? []), 'is_numeric'))
                ->pluck('slug')
                ->all();

            foreach ((array) ($value['items'] ?? []) as $item) {
                $slug = is_array($item) ? ($item['grammar_slug'] ?? null) : null;
                if (is_string($slug) && ! in_array($slug, $attached, true)) {
                    $fail("Cột \"{$slug}\" trỏ tới một mẫu ngữ pháp không nằm trong danh sách được so sánh.");
                }
            }
        };
    }
}
