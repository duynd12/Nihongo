<?php

declare(strict_types=1);

namespace App\Domain\Curriculum\Snapshots;

use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Curriculum\Models\Lesson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** @implements Snapshotter<Lesson> */
final class LessonSnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'number', 'slug', 'title_ja', 'title_vi', 'summary_vi',
        'sort_order', 'seo_title', 'seo_description',
    ];

    public function snapshot(Model $model): array
    {
        return SnapshotRules::only($model->only(self::FIELDS), self::FIELDS);
    }

    public function rules(?Model $model, array $input): array
    {
        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'number' => [
                'required', 'integer', 'min:1', 'max:9999',
                Rule::unique('lessons', 'number')->where('level_id', (int) ($input['level_id'] ?? 0))->ignore($model?->getKey()),
            ],
            'slug' => ['required', 'string', 'max:120', 'regex:'.SnapshotRules::SLUG, Rule::unique('lessons', 'slug')->ignore($model?->getKey())],
            'title_ja' => ['nullable', 'string', 'max:255', SnapshotRules::furigana()],
            'title_vi' => ['required', 'string', 'max:255'],
            'summary_vi' => ['required', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? $data['number'] ?? 0);

        return $data;
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();
    }

    public function publishProblems(array $snapshot): array
    {
        return [];
    }

    public function label(array $snapshot): string
    {
        return "Bài {$snapshot['number']}: {$snapshot['title_vi']}";
    }
}
