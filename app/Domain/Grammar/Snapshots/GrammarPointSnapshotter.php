<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Snapshots;

use App\Domain\Cms\Snapshots\SnapshotRules;
use App\Domain\Cms\Snapshots\Snapshotter;
use App\Domain\Grammar\Diagrams\DiagramValidator;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Enums\FormationInput;
use App\Domain\Grammar\Enums\GrammarRelationType;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarComponent;
use App\Domain\Grammar\Models\GrammarFormationRule;
use App\Domain\Grammar\Models\GrammarMistake;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Grammar\Models\GrammarSection;
use BackedEnum;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/**
 * A grammar point with everything a learner sees: the 9 teaching sections,
 * formation rules, components, examples, mistakes, references, diagrams and links.
 *
 * @implements Snapshotter<GrammarPoint>
 */
final class GrammarPointSnapshotter implements Snapshotter
{
    private const array FIELDS = [
        'level_id', 'lesson_id', 'slug', 'title_vi', 'structure_ja', 'reading_hiragana', 'romaji',
        'meaning_vi', 'literal_meaning_vi', 'function_vi', 'speaker_perspective_vi', 'sort_order',
        'seo_title', 'seo_description',
    ];

    private const array FORMATION = ['input_form', 'pattern', 'example_ja', 'note_vi'];

    private const array COMPONENT = ['text_ja', 'romaji', 'role', 'meaning_vi', 'explanation_vi'];

    private const array EXAMPLE = ['sentence_ja', 'romaji', 'translation_vi', 'note_vi', 'audio_asset_id'];

    private const array MISTAKE = ['wrong_ja', 'correct_ja', 'explanation_vi'];

    private const array REFERENCE = ['source_title', 'locator', 'note'];

    private const array DIAGRAM = ['type', 'title_vi', 'caption_vi', 'definition'];

    private const array RELATION = ['related_grammar_point_id', 'type'];

    public function __construct(private readonly DiagramValidator $diagrams) {}

    public function snapshot(Model $model): array
    {
        $model->loadMissing(['sections', 'formationRules', 'components', 'examples', 'mistakes', 'references', 'diagrams', 'relatedGrammar']);

        $sections = array_fill_keys(array_column(GrammarSectionKey::cases(), 'value'), null);
        foreach ($model->sections as $section) {
            // Blank prose means "not written", the same as a missing row.
            $sections[$section->section_key->value] = trim((string) $section->body_md) !== '' ? $section->body_md : null;
        }

        return [
            ...SnapshotRules::only($model->only(self::FIELDS), self::FIELDS),
            'sections' => $sections,
            'formation_rules' => $this->plainRows($model->formationRules, self::FORMATION),
            'components' => $this->plainRows($model->components, self::COMPONENT),
            'examples' => $this->plainRows($model->examples, self::EXAMPLE),
            'mistakes' => $this->plainRows($model->mistakes, self::MISTAKE),
            'references' => $this->plainRows($model->references, self::REFERENCE),
            'diagrams' => $this->plainRows($model->diagrams, self::DIAGRAM),
            'relations' => $model->relatedGrammar
                ->map(fn (GrammarPoint $related) => [
                    'related_grammar_point_id' => $related->id,
                    'type' => self::pivotType($related),
                ])
                ->values()->all(),
        ];
    }

    public function rules(?Model $model, array $input): array
    {
        $furigana = SnapshotRules::furigana();

        return [
            'level_id' => ['required', 'integer', Rule::exists('levels', 'id')],
            'lesson_id' => ['nullable', 'integer', Rule::exists('lessons', 'id')->where('level_id', (int) ($input['level_id'] ?? 0))],
            'slug' => ['required', 'string', 'max:160', 'regex:'.SnapshotRules::SLUG, Rule::unique('grammar_points', 'slug')->ignore($model?->getKey())],
            'title_vi' => ['required', 'string', 'max:255'],
            'structure_ja' => ['required', 'string', 'max:255', $furigana],
            'reading_hiragana' => ['nullable', 'string', 'max:255'],
            'romaji' => ['nullable', 'string', 'max:255'],
            'meaning_vi' => ['required', 'string', 'max:255'],
            'literal_meaning_vi' => ['nullable', 'string', 'max:2000'],
            'function_vi' => ['nullable', 'string', 'max:2000'],
            'speaker_perspective_vi' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],

            'sections' => ['required', 'array:'.implode(',', array_column(GrammarSectionKey::cases(), 'value'))],
            'sections.*' => ['nullable', 'string', 'max:20000'],

            'formation_rules' => ['present', 'array', 'max:20'],
            'formation_rules.*.input_form' => ['required', Rule::enum(FormationInput::class)],
            'formation_rules.*.pattern' => ['required', 'string', 'max:255', $furigana],
            'formation_rules.*.example_ja' => ['nullable', 'string', 'max:255', $furigana],
            'formation_rules.*.note_vi' => ['nullable', 'string', 'max:500'],

            'components' => ['present', 'array', 'max:20'],
            'components.*.text_ja' => ['required', 'string', 'max:255', $furigana],
            'components.*.romaji' => ['nullable', 'string', 'max:255'],
            'components.*.role' => ['required', Rule::enum(ComponentRole::class)],
            'components.*.meaning_vi' => ['required', 'string', 'max:255'],
            'components.*.explanation_vi' => ['nullable', 'string', 'max:1000'],

            'examples' => ['present', 'array', 'max:30'],
            'examples.*.sentence_ja' => ['required', 'string', 'max:500', $furigana],
            'examples.*.romaji' => ['nullable', 'string', 'max:500'],
            'examples.*.translation_vi' => ['required', 'string', 'max:500'],
            'examples.*.note_vi' => ['nullable', 'string', 'max:1000'],
            'examples.*.audio_asset_id' => ['nullable', 'integer', Rule::exists('media_assets', 'id')->where('kind', 'audio')],

            'mistakes' => ['present', 'array', 'max:20'],
            'mistakes.*.wrong_ja' => ['required', 'string', 'max:500', $furigana],
            'mistakes.*.correct_ja' => ['required', 'string', 'max:500', $furigana],
            'mistakes.*.explanation_vi' => ['required', 'string', 'max:1000'],

            'references' => ['present', 'array', 'max:10'],
            'references.*.source_title' => ['required', 'string', 'max:255'],
            'references.*.locator' => ['nullable', 'string', 'max:255'],
            'references.*.note' => ['nullable', 'string', 'max:255'],

            'diagrams' => ['present', 'array', 'max:10'],
            'diagrams.*' => [$this->diagramRule()],
            'diagrams.*.type' => ['required', Rule::enum(DiagramType::class)],
            'diagrams.*.title_vi' => ['nullable', 'string', 'max:255'],
            'diagrams.*.caption_vi' => ['nullable', 'string', 'max:1000'],
            'diagrams.*.definition' => ['required', 'array'],

            'relations' => ['present', 'array', 'max:20'],
            'relations.*.related_grammar_point_id' => [
                'required', 'integer', 'distinct', Rule::exists('grammar_points', 'id'),
                ...($model !== null ? [Rule::notIn([$model->getKey()])] : []),
            ],
            'relations.*.type' => ['required', Rule::enum(GrammarRelationType::class)],
        ];
    }

    public function normalize(array $validated): array
    {
        $data = SnapshotRules::only($validated, self::FIELDS);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $sections = array_fill_keys(array_column(GrammarSectionKey::cases(), 'value'), null);
        foreach ($validated['sections'] ?? [] as $key => $body) {
            $sections[$key] = is_string($body) && trim($body) !== '' ? $body : null;
        }

        return [
            ...$data,
            'sections' => $sections,
            'formation_rules' => SnapshotRules::rows($validated['formation_rules'] ?? [], self::FORMATION),
            'components' => SnapshotRules::rows($validated['components'] ?? [], self::COMPONENT),
            'examples' => SnapshotRules::rows($validated['examples'] ?? [], self::EXAMPLE),
            'mistakes' => SnapshotRules::rows($validated['mistakes'] ?? [], self::MISTAKE),
            'references' => SnapshotRules::rows($validated['references'] ?? [], self::REFERENCE),
            'diagrams' => SnapshotRules::rows($validated['diagrams'] ?? [], self::DIAGRAM),
            'relations' => SnapshotRules::rows($validated['relations'] ?? [], self::RELATION),
        ];
    }

    public function apply(Model $model, array $snapshot): void
    {
        $model->fill(SnapshotRules::only($snapshot, self::FIELDS))->save();

        $model->sections()->delete();
        foreach ($snapshot['sections'] ?? [] as $key => $body) {
            if (is_string($body) && trim($body) !== '') {
                $model->sections()->create(['section_key' => $key, 'body_md' => $body]);
            }
        }

        SnapshotRules::replaceChildren($model->formationRules(), $snapshot['formation_rules'] ?? []);
        SnapshotRules::replaceChildren($model->components(), $snapshot['components'] ?? []);
        SnapshotRules::replaceChildren($model->examples(), $snapshot['examples'] ?? []);
        SnapshotRules::replaceChildren($model->mistakes(), $snapshot['mistakes'] ?? []);
        SnapshotRules::replaceChildren($model->references(), $snapshot['references'] ?? []);
        SnapshotRules::replaceChildren($model->diagrams(), array_map(
            fn (array $diagram) => [...$diagram, 'schema_version' => 1],
            $snapshot['diagrams'] ?? [],
        ));

        $model->relatedGrammar()->sync(collect((array) ($snapshot['relations'] ?? []))
            ->mapWithKeys(fn (array $relation) => [$relation['related_grammar_point_id'] => ['type' => $relation['type']]])
            ->all());

        $model->unsetRelations();
    }

    public function publishProblems(array $snapshot): array
    {
        // Reuse the model's own rule so publishing and the public page agree on
        // what "a complete teaching section" means.
        $point = new GrammarPoint;
        $point->setRelation('sections', collect((array) ($snapshot['sections'] ?? []))
            ->filter(fn ($body) => is_string($body))
            ->map(fn (string $body, string $key) => new GrammarSection(['section_key' => $key, 'body_md' => $body]))
            ->values());
        $point->setRelation('formationRules', collect((array) ($snapshot['formation_rules'] ?? []))->map(fn () => new GrammarFormationRule));
        $point->setRelation('components', collect((array) ($snapshot['components'] ?? []))->map(fn () => new GrammarComponent));
        $point->setRelation('mistakes', collect((array) ($snapshot['mistakes'] ?? []))->map(fn () => new GrammarMistake));

        return array_map(
            fn (GrammarSectionKey $key) => "Chưa viết mục {$key->position()}: {$key->heading()}",
            $point->missingRequiredSections(),
        );
    }

    public function label(array $snapshot): string
    {
        return "{$snapshot['structure_ja']} – {$snapshot['meaning_vi']}";
    }

    private static function pivotType(Model $related): string
    {
        $type = $related->getRelation('pivot')->getAttribute('type');

        return $type instanceof BackedEnum ? (string) $type->value : (string) $type;
    }

    /** Runs the same schema + semantic checks the public page relies on. */
    private function diagramRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (! is_array($value) || ! is_array($value['definition'] ?? null)) {
                return;
            }

            $type = DiagramType::tryFrom((string) ($value['type'] ?? ''));
            if ($type === null) {
                return;
            }

            $result = $this->diagrams->validate($type, $value['definition']);
            foreach (array_slice($result->errors, 0, 5) as $error) {
                $fail("Sơ đồ không hợp lệ ({$error->code}) tại {$error->path}: {$error->message}");
            }
        };
    }

    /**
     * @param  iterable<Model>  $models
     * @param  list<string>  $keys
     * @return list<array<string, mixed>>
     */
    private function plainRows(iterable $models, array $keys): array
    {
        $rows = [];
        foreach ($models as $model) {
            $rows[] = array_map(
                fn ($value) => $value instanceof BackedEnum ? $value->value : $value,
                SnapshotRules::only($model->only($keys), $keys),
            );
        }

        return $rows;
    }
}
