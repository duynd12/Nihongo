<?php

declare(strict_types=1);

namespace App\Domain\Cms\Queries;

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Enums\RevisionStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Cms\Snapshots\SnapshotDiff;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Enums\ExerciseKind;
use App\Domain\Exercise\Enums\QuestionType;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Enums\FormationInput;
use App\Domain\Grammar\Enums\GrammarRelationType;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Enums\KanjiTopic;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Enums\VerbGroup;
use App\Domain\Vocabulary\Enums\VocabularyRelationType;
use App\Domain\Vocabulary\Enums\WordType;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use BackedEnum;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

/** Read models for the admin CMS (lists, editor payloads, dashboard numbers). */
final class AdminContent
{
    /** @return array<string, mixed> */
    public function index(ContentType $type, ?string $search, ?ContentStatus $status): array
    {
        $paginator = $type->query()
            ->when($status, fn (Builder $q) => $q->where('status', $status))
            ->when($search !== null && $search !== '', fn (Builder $q) => $this->search($type, $q, (string) $search))
            ->with(match ($type) {
                ContentType::Lesson, ContentType::Comparison, ContentType::Kanji => ['level:id,code,slug'],
                default => ['level:id,code', 'lesson:id,number'],
            })
            ->orderByDesc('updated_at')
            ->paginate(25)
            ->withQueryString();

        $open = ContentRevision::query()
            ->where('revisionable_type', $type->value)
            ->whereIn('revisionable_id', collect($paginator->items())->pluck('id'))
            ->open()
            ->get()
            ->keyBy('revisionable_id');

        return [
            'items' => collect($paginator->items())->map(function (Model $model) use ($type, $open) {
                /** @var Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model */
                return [
                    'id' => $model->getKey(),
                    // Raw attributes are enough for a label and avoid loading child records per row.
                    'label' => $type->snapshotter()->label($model->getAttributes()),
                    'context' => $this->context($model),
                    'status' => $model->status->value,
                    'status_label' => $model->status->label(),
                    'updated_at' => $model->updated_at?->toIso8601String(),
                    'open_revision' => ($rev = $open->get($model->getKey())) ? $this->revisionSummary($rev) : null,
                ];
            })->all(),
            'meta' => $this->meta($paginator),
        ];
    }

    /** @return array<string, mixed> */
    public function editor(ContentType $type, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji|null $model, User $user): array
    {
        $snapshotter = $type->snapshotter();
        $open = $model !== null ? $this->openRevision($model) : null;

        return [
            'type' => ['value' => $type->value, 'label' => $type->label()],
            'content' => $model === null ? null : [
                'id' => $model->getKey(),
                'status' => $model->status->value,
                'status_label' => $model->status->label(),
                'public_url' => $model->status === ContentStatus::Published ? $this->publicUrl($model) : null,
            ],
            'snapshot' => $open !== null ? $open->snapshot : ($model !== null ? $snapshotter->snapshot($model) : $snapshotter->normalize([])),
            'revision' => $open !== null ? [
                ...$this->revisionSummary($open),
                'publish_problems' => $snapshotter->publishProblems($open->snapshot),
                // What publishing would change on the live page (empty for content never published).
                'changes' => $model->status === ContentStatus::Published
                    ? SnapshotDiff::between($snapshotter->snapshot($model), $open->snapshot)
                    : null,
            ] : null,
            'history' => $model === null ? [] : $this->history($model, $user),
            'options' => $this->options($type, $model),
            'can' => [
                'update' => $model === null ? Gate::allows('create', $type->modelClass()) : Gate::allows('update', $model),
                'preview' => $model !== null && Gate::allows('preview', $model),
                'submit' => $open !== null && Gate::allows('submit', $open),
                'publish' => $open !== null && Gate::allows('publish', $open),
                'unpublish' => $model !== null && Gate::allows('unpublish', $model),
                'archive' => $model !== null && Gate::allows('archive', $model),
            ],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function pendingReviews(int $limit = 20): array
    {
        return ContentRevision::query()
            ->where('status', RevisionStatus::PendingReview)
            ->with(['author:id,name', 'editor:id,name'])
            ->oldest('submitted_at')
            ->limit($limit)
            ->get()
            ->map(fn (ContentRevision $rev) => $this->revisionSummary($rev))
            ->values()
            ->all();
    }

    /** @return array<int, array<string, mixed>> */
    public function openRevisionsBy(User $user, int $limit = 10): array
    {
        return ContentRevision::query()
            ->open()
            ->where(fn (Builder $q) => $q->where('author_id', $user->id)->orWhere('updated_by', $user->id))
            ->with(['author:id,name', 'editor:id,name'])
            ->latest('updated_at')
            ->limit($limit)
            ->get()
            ->map(fn (ContentRevision $rev) => $this->revisionSummary($rev))
            ->values()
            ->all();
    }

    /** @return list<array{type: string, label: string, counts: array<string, int>}> */
    public function statusCounts(): array
    {
        return array_map(function (ContentType $type) {
            $counts = $type->query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

            return [
                'type' => $type->value,
                'label' => $type->label(),
                'counts' => collect(ContentStatus::cases())->mapWithKeys(fn (ContentStatus $s) => [$s->value => (int) ($counts[$s->value] ?? 0)])->all(),
            ];
        }, ContentType::cases());
    }

    /** @return array<string, mixed> */
    public function revisionSummary(ContentRevision $revision): array
    {
        $type = ContentType::from($revision->revisionable_type);

        return [
            'id' => $revision->id,
            'content_type' => $type->value,
            'content_type_label' => $type->label(),
            'content_id' => $revision->revisionable_id,
            'label' => $type->snapshotter()->label($revision->snapshot),
            'version' => $revision->version,
            'status' => $revision->status->value,
            'status_label' => $revision->status->label(),
            'change_summary' => $revision->change_summary,
            'review_note' => $revision->review_note,
            'author' => $revision->author?->name,
            'editor' => $revision->editor?->name,
            'reviewer' => $revision->reviewer?->name,
            'submitted_at' => $revision->submitted_at?->toIso8601String(),
            'reviewed_at' => $revision->reviewed_at?->toIso8601String(),
            'updated_at' => $revision->updated_at->toIso8601String(),
        ];
    }

    private function openRevision(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model): ?ContentRevision
    {
        return ContentRevision::query()
            ->whereMorphedTo('revisionable', $model)
            ->open()
            ->with(['author:id,name', 'editor:id,name', 'reviewer:id,name'])
            ->latest('version')
            ->first();
    }

    /** @return array<int, array<string, mixed>> */
    private function history(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, User $user): array
    {
        return ContentRevision::query()
            ->whereMorphedTo('revisionable', $model)
            ->with(['author:id,name', 'editor:id,name', 'reviewer:id,name'])
            ->latest('version')
            ->limit(50)
            ->get()
            ->map(fn (ContentRevision $rev) => [
                ...$this->revisionSummary($rev),
                'can_restore' => $user->can('restore', $rev),
                'can_publish' => $user->can('publish', $rev),
            ])
            ->values()
            ->all();
    }

    /** @return array<string, mixed> */
    private function options(ContentType $type, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji|null $model): array
    {
        $levels = Level::query()->orderBy('sort_order')->get(['id', 'code', 'title_vi'])
            ->map(fn (Level $l) => ['value' => $l->id, 'label' => "{$l->code} · {$l->title_vi}"])->all();
        $lessons = Lesson::query()->orderBy('level_id')->orderBy('number')->get(['id', 'level_id', 'number', 'title_vi'])
            ->map(fn (Lesson $l) => ['value' => $l->id, 'level_id' => $l->level_id, 'label' => "Bài {$l->number}: {$l->title_vi}"])->all();

        return match ($type) {
            ContentType::Lesson => ['levels' => $levels],
            ContentType::Kanji => ['levels' => $levels, 'topics' => $this->enumOptions(KanjiTopic::cases())],
            ContentType::Comparison => [
                'levels' => $levels,
                'grammar' => GrammarPoint::query()
                    ->orderBy('level_id')->orderBy('sort_order')
                    ->get(['id', 'slug', 'structure_ja', 'meaning_vi'])
                    ->map(fn (GrammarPoint $g) => ['value' => $g->id, 'slug' => $g->slug, 'label' => "{$g->structure_ja} – {$g->meaning_vi}"])->all(),
                'diagram_types' => $this->enumOptions([DiagramType::Comparison]),
            ],
            ContentType::Grammar => [
                'levels' => $levels,
                'lessons' => $lessons,
                'sections' => array_map(fn (GrammarSectionKey $k) => [
                    'value' => $k->value,
                    'label' => $k->heading(),
                    'position' => $k->position(),
                    'required' => in_array($k, GrammarSectionKey::required(), true),
                ], GrammarSectionKey::cases()),
                'formation_inputs' => $this->enumOptions(FormationInput::cases()),
                'component_roles' => $this->enumOptions(ComponentRole::cases()),
                'diagram_types' => $this->enumOptions(DiagramType::cases()),
                'relation_types' => $this->enumOptions(GrammarRelationType::cases()),
                'related_candidates' => GrammarPoint::query()
                    ->when($model, fn (Builder $q) => $q->whereKeyNot($model->getKey()))
                    ->orderBy('level_id')->orderBy('sort_order')
                    ->get(['id', 'structure_ja', 'meaning_vi'])
                    ->map(fn (GrammarPoint $g) => ['value' => $g->id, 'label' => "{$g->structure_ja} – {$g->meaning_vi}"])->all(),
            ],
            ContentType::Exercise => [
                'levels' => $levels,
                'lessons' => $lessons,
                'grammar' => GrammarPoint::query()
                    ->orderBy('level_id')->orderBy('sort_order')
                    ->get(['id', 'level_id', 'structure_ja', 'meaning_vi'])
                    ->map(fn (GrammarPoint $g) => ['value' => $g->id, 'level_id' => $g->level_id, 'label' => "{$g->structure_ja} – {$g->meaning_vi}"])->all(),
                'kinds' => $this->enumOptions(ExerciseKind::cases()),
                'question_types' => array_map(fn (QuestionType $t) => [
                    'value' => $t->value, 'label' => $t->label(), 'mode' => $t->answerMode()->value,
                ], QuestionType::cases()),
            ],
            ContentType::Vocabulary => [
                'levels' => $levels,
                'lessons' => $lessons,
                'word_types' => $this->enumOptions(WordType::cases()),
                'verb_groups' => $this->enumOptions(VerbGroup::cases()),
                'relation_types' => $this->enumOptions(VocabularyRelationType::cases()),
                'related_candidates' => Vocabulary::query()
                    ->when($model, fn (Builder $q) => $q->whereKeyNot($model->getKey()))
                    ->orderBy('level_id')->orderBy('sort_order')
                    ->get(['id', 'kanji', 'hiragana', 'katakana', 'meaning_vi'])
                    ->map(fn (Vocabulary $v) => ['value' => $v->id, 'label' => "{$v->headword()} – {$v->meaning_vi}"])->all(),
            ],
        };
    }

    /**
     * @param  list<BackedEnum>  $cases
     * @return list<array{value: string, label: string}>
     */
    private function enumOptions(array $cases): array
    {
        return array_map(fn (BackedEnum $case) => ['value' => (string) $case->value, 'label' => method_exists($case, 'label') ? $case->label() : (string) $case->value], $cases);
    }

    /** @param Builder<Model> $query */
    private function search(ContentType $type, Builder $query, string $term): void
    {
        $like = '%'.addcslashes($term, '%_\\').'%';
        $columns = match ($type) {
            ContentType::Lesson => ['title_vi', 'title_ja', 'slug'],
            ContentType::Grammar => ['structure_ja', 'meaning_vi', 'title_vi', 'romaji', 'slug'],
            ContentType::Vocabulary => ['kanji', 'hiragana', 'katakana', 'romaji', 'meaning_vi', 'slug'],
            ContentType::Comparison => ['title_vi', 'summary_vi', 'slug'],
            ContentType::Exercise => ['title_vi', 'description_vi', 'slug'],
            ContentType::Kanji => ['character', 'han_viet', 'meaning_vi', 'on_readings', 'kun_readings', 'slug'],
        };

        $query->where(function (Builder $q) use ($columns, $like) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', $like);
            }
        });
    }

    private function context(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model): string
    {
        if ($model instanceof Lesson || $model instanceof GrammarComparison || $model instanceof Kanji) {
            return $model->level->code;
        }

        return trim($model->level->code.($model->lesson !== null ? " · Bài {$model->lesson->number}" : ''));
    }

    private function publicUrl(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model): string
    {
        return match (true) {
            $model instanceof Lesson => route('lessons.show', [$model->level->slug, $model->number]),
            $model instanceof GrammarPoint => route('grammar.show', $model->slug),
            $model instanceof Vocabulary => route('vocabulary.show', $model->slug),
            $model instanceof GrammarComparison => route('comparisons.show', $model->slug),
            $model instanceof Exercise => route('exercises.show', $model->slug),
            $model instanceof Kanji => route('kanji.show', $model->slug),
        };
    }

    /**
     * @param  LengthAwarePaginator<int, Model>  $paginator
     * @return array<string, int>
     */
    private function meta(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }
}
