<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Snapshots;

use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\VocabularyRelationType;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** @implements Snapshotter<Vocabulary> */
final class VocabularySnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'lesson_id', 'slug', 'kanji', 'hiragana', 'katakana', 'romaji', 'meaning_vi',
        'word_type', 'verb_group', 'pitch_accent', 'note_vi', 'audio_asset_id', 'image_asset_id', 'sort_order',
    ];

    private const array EXAMPLE = ['sentence_ja', 'romaji', 'translation_vi', 'audio_asset_id'];

    private const array RELATION = ['related_vocabulary_id', 'type'];

    public function snapshot(Model $model): array
    {
        $model->loadMissing(['examples', 'relatedWords']);

        return [
            // Raw attributes: enum columns stay plain strings.
            ...SnapshotRules::only($model->getAttributes(), self::FIELDS),
            'examples' => SnapshotRules::rows($model->examples->map->only(self::EXAMPLE)->all(), self::EXAMPLE),
            'relations' => $model->relatedWords
                ->map(fn (Vocabulary $word) => ['related_vocabulary_id' => $word->id, 'type' => (string) $word->getRelation('pivot')->getAttribute('type')])
                ->values()->all(),
        ];
    }

    public function rules(?Model $model, array $input): array
    {
        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'lesson_id' => ['nullable', 'integer', Rule::exists('lessons', 'id')->where('level_id', (int) ($input['level_id'] ?? 0))],
            'slug' => ['required', 'string', 'max:160', 'regex:'.SnapshotRules::SLUG, Rule::unique('vocabulary', 'slug')->ignore($model?->getKey())],
            'kanji' => ['nullable', 'string', 'max:100'],
            'hiragana' => ['nullable', 'required_without:katakana', 'string', 'max:100'],
            'katakana' => ['nullable', 'string', 'max:100'],
            'romaji' => ['required', 'string', 'max:150'],
            'meaning_vi' => ['required', 'string', 'max:500'],
            'word_type' => ['required', Rule::enum(WordType::class)],
            'verb_group' => ['nullable', Rule::enum(VerbGroup::class)],
            'pitch_accent' => ['nullable', 'string', 'max:32'],
            'note_vi' => ['nullable', 'string', 'max:2000'],
            'audio_asset_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->where('kind', 'audio')],
            'image_asset_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->where('kind', 'image')],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],

            'examples' => ['present', 'array', 'max:20'],
            'examples.*.sentence_ja' => ['required', 'string', 'max:500', SnapshotRules::furigana()],
            'examples.*.romaji' => ['nullable', 'string', 'max:500'],
            'examples.*.translation_vi' => ['required', 'string', 'max:500'],
            'examples.*.audio_asset_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->where('kind', 'audio')],

            'relations' => ['present', 'array', 'max:20'],
            'relations.*.related_vocabulary_id' => [
                'required', 'integer', 'distinct', Rule::exists('vocabulary', 'id'),
                ...($model !== null ? [Rule::notIn([$model->getKey()])] : []),
            ],
            'relations.*.type' => ['required', Rule::enum(VocabularyRelationType::class)],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return [
            ...$data,
            'examples' => SnapshotRules::rows($validated['examples'] ?? [], self::EXAMPLE),
            'relations' => SnapshotRules::rows($validated['relations'] ?? [], self::RELATION),
        ];
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();

        SnapshotRules::replaceChildren($model->examples(), $snapshot['examples'] ?? []);
        $model->relatedWords()->sync(collect((array) ($snapshot['relations'] ?? []))
            ->mapWithKeys(fn (array $relation) => [$relation['related_vocabulary_id'] => ['type' => $relation['type']]])
            ->all());
    }

    public function publishProblems(array $snapshot): array
    {
        return [];
    }

    public function label(array $snapshot): string
    {
        $headword = $snapshot['kanji'] ?? $snapshot['hiragana'] ?? $snapshot['katakana'] ?? '';

        return "{$headword} – {$snapshot['meaning_vi']}";
    }
}
