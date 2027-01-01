<?php

declare(strict_types=1);

namespace App\Domain\Kanji\Snapshots;

use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** @implements Snapshotter<Kanji> */
final class KanjiSnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'slug', 'character', 'han_viet', 'meaning_vi', 'on_readings', 'kun_readings',
        'stroke_count', 'topic', 'mnemonic_vi', 'note_vi', 'sort_order',
    ];

    private const array WORD = ['word_ja', 'romaji', 'meaning_vi'];

    public function snapshot(Model $model): array
    {
        $model->loadMissing('words');

        return [
            // Raw attributes: enum columns stay plain strings.
            ...SnapshotRules::only($model->getAttributes(), self::FIELDS),
            'words' => SnapshotRules::rows($model->words->map->only(self::WORD)->all(), self::WORD),
        ];
    }

    public function rules(?Model $model, array $input): array
    {
        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'slug' => ['required', 'string', 'max:160', 'regex:'.SnapshotRules::SLUG, Rule::unique('kanji', 'slug')->ignore($model?->getKey())],
            'character' => ['required', 'string', 'regex:/^\p{Han}$/u', Rule::unique('kanji', 'character')->ignore($model?->getKey())],
            'han_viet' => ['required', 'string', 'max:50'],
            'meaning_vi' => ['required', 'string', 'max:255'],
            'on_readings' => ['nullable', 'required_without:kun_readings', 'string', 'max:100', 'regex:/^[\p{Katakana}ー、（）]+$/u'],
            'kun_readings' => ['nullable', 'string', 'max:150', 'regex:/^[\p{Hiragana}ー、（）]+$/u'],
            'stroke_count' => ['required', 'integer', 'min:1', 'max:64'],
            'topic' => ['required', Rule::enum(KanjiTopic::class)],
            'mnemonic_vi' => ['nullable', 'string', 'max:2000', SnapshotRules::furigana()],
            'note_vi' => ['nullable', 'string', 'max:2000', SnapshotRules::furigana()],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],

            'words' => ['present', 'array', 'max:20'],
            'words.*.word_ja' => ['required', 'string', 'max:200', SnapshotRules::furigana()],
            'words.*.romaji' => ['nullable', 'string', 'max:150'],
            'words.*.meaning_vi' => ['required', 'string', 'max:255'],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return [...$data, 'words' => SnapshotRules::rows($validated['words'] ?? [], self::WORD)];
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();

        SnapshotRules::replaceChildren($model->words(), $snapshot['words'] ?? []);
    }

    public function publishProblems(array $snapshot): array
    {
        return ($snapshot['words'] ?? []) === [] ? ['Cần ít nhất một từ ví dụ.'] : [];
    }

    public function label(array $snapshot): string
    {
        return "{$snapshot['character']} ({$snapshot['han_viet']}) – {$snapshot['meaning_vi']}";
    }
}
