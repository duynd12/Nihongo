<?php

declare(strict_types=1);

namespace App\Domain\Cms;

use App\Domain\Cms\Audit\AuditLogger;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Enums\RevisionStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * The editorial state machine.
 *
 *   edit ─▶ draft ─submit─▶ pending_review ─publish─▶ published (live rows updated)
 *                 ◀─reject── (rejected, editable again)
 *
 * Rules:
 * - Published content is only changed by publish(); drafts live in content_revisions.
 * - Content that has never been published (draft/archived rows) is not public, so
 *   saving a draft also writes it to the live row to keep admin lists accurate.
 * - Whoever wrote or last edited a revision cannot approve it (four-eyes).
 * - Every step is recorded in the audit log.
 * Authorization (who may call what) is checked by policies before these methods run.
 */
final class ContentWorkflow
{
    public function __construct(private readonly AuditLogger $audit) {}

    /**
     * Create a new content item with its first draft revision.
     *
     * @param  array<string, mixed>  $snapshot  normalized snapshot
     */
    public function create(ContentType $type, array $snapshot, User $editor, ?string $summary = null): ContentRevision
    {
        return DB::transaction(function () use ($type, $snapshot, $editor, $summary) {
            $class = $type->modelClass();
            /** @var Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model */
            $model = new $class;
            $model->forceFill(['status' => ContentStatus::Draft]);
            $type->snapshotter()->apply($model, $snapshot);

            $revision = $this->newRevision($model, $snapshot, $editor, $summary, 1);
            $this->audit->record($editor, 'content.created', $model, ['version' => 1], $type->snapshotter()->label($snapshot));

            return $revision;
        });
    }

    /**
     * Save changes as the open draft (creating a new revision when none is open).
     * Editing a revision that is waiting for review sends it back to draft.
     *
     * @param  array<string, mixed>  $snapshot  normalized snapshot
     */
    public function saveDraft(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, array $snapshot, User $editor, ?string $summary = null): ContentRevision
    {
        return DB::transaction(function () use ($model, $snapshot, $editor, $summary) {
            $type = ContentType::forModel($model);
            $revision = $this->openRevision($model, lock: true);

            if ($revision === null) {
                $revision = $this->newRevision($model, $snapshot, $editor, $summary, $this->nextVersion($model));
            } else {
                $revision->forceFill([
                    'snapshot' => $snapshot,
                    'status' => RevisionStatus::Draft,
                    'updated_by' => $editor->id,
                    'change_summary' => $summary ?? $revision->change_summary,
                    'submitted_at' => null,
                ])->save();
            }

            if (! $this->isLive($model)) {
                $type->snapshotter()->apply($model, $snapshot);
                $this->setLiveStatus($model, ContentStatus::Draft);
            }

            $this->audit->record($editor, 'content.draft_saved', $model, ['version' => $revision->version], $type->snapshotter()->label($snapshot));

            return $revision;
        });
    }

    public function submit(ContentRevision $revision, User $editor): ContentRevision
    {
        return DB::transaction(function () use ($revision, $editor) {
            $revision = $this->lock($revision);
            $this->expectStatus($revision, [RevisionStatus::Draft, RevisionStatus::Rejected], 'Chỉ gửi duyệt được bản nháp.');

            $revision->forceFill(['status' => RevisionStatus::PendingReview, 'submitted_at' => now()])->save();

            $model = $this->subject($revision);
            if (! $this->isLive($model)) {
                $this->setLiveStatus($model, ContentStatus::PendingReview);
            }

            $this->audit->record($editor, 'revision.submitted', $model, ['version' => $revision->version], $this->label($revision));

            return $revision;
        });
    }

    public function reject(ContentRevision $revision, User $reviewer, string $note): ContentRevision
    {
        return DB::transaction(function () use ($revision, $reviewer, $note) {
            $revision = $this->lock($revision);
            $this->expectStatus($revision, [RevisionStatus::PendingReview], 'Chỉ trả lại được bản đang chờ duyệt.');
            $this->expectNotContributor($revision, $reviewer);

            $revision->forceFill([
                'status' => RevisionStatus::Rejected,
                'reviewer_id' => $reviewer->id,
                'review_note' => $note,
                'reviewed_at' => now(),
            ])->save();

            $model = $this->subject($revision);
            if (! $this->isLive($model)) {
                $this->setLiveStatus($model, ContentStatus::Draft);
            }

            $this->audit->record($reviewer, 'revision.rejected', $model, ['version' => $revision->version, 'note' => $note], $this->label($revision));

            return $revision;
        });
    }

    /** Approve a pending revision and make it the live, public version in one transaction. */
    public function publish(ContentRevision $revision, User $reviewer): ContentRevision
    {
        return DB::transaction(function () use ($revision, $reviewer) {
            $revision = $this->lock($revision);
            $this->expectStatus($revision, [RevisionStatus::PendingReview], 'Chỉ xuất bản được bản đang chờ duyệt.');
            $this->expectNotContributor($revision, $reviewer);

            $model = $this->subject($revision);
            $type = ContentType::forModel($model);
            $snapshotter = $type->snapshotter();

            // Re-validate: slugs or linked records may have changed since the draft was saved.
            $validator = Validator::make($revision->snapshot, $snapshotter->rules($model, $revision->snapshot));
            if ($validator->fails()) {
                throw new WorkflowException('Bản này không còn hợp lệ, cần sửa trước khi xuất bản.', array_values($validator->errors()->all()));
            }

            $problems = $snapshotter->publishProblems($revision->snapshot);
            if ($problems !== []) {
                throw new WorkflowException('Nội dung chưa đủ để xuất bản.', $problems);
            }

            $snapshotter->apply($model, $revision->snapshot);
            $model->markPublished();
            if ($model instanceof GrammarPoint) {
                // Grammar records who approved the explanation (shown as "đã duyệt").
                $model->forceFill(['editorial_reviewed_by' => $reviewer->id, 'editorial_reviewed_at' => now()]);
            }
            $model->save();

            ContentRevision::query()
                ->whereMorphedTo('revisionable', $model)
                ->where('status', RevisionStatus::Published)
                ->update(['status' => RevisionStatus::Superseded]);

            $revision->forceFill([
                'status' => RevisionStatus::Published,
                'reviewer_id' => $reviewer->id,
                'reviewed_at' => now(),
                'published_at' => now(),
            ])->save();

            $this->audit->record($reviewer, 'revision.published', $model, ['version' => $revision->version], $this->label($revision));

            return $revision;
        });
    }

    /** Start a new draft from an older revision. It still has to be reviewed. */
    public function restore(ContentRevision $source, User $editor): ContentRevision
    {
        $model = $this->subject($source);
        $restored = $this->saveDraft($model, $source->snapshot, $editor, "Khôi phục từ phiên bản {$source->version}");
        $this->audit->record($editor, 'revision.restored', $model, ['from_version' => $source->version, 'version' => $restored->version], $this->label($source));

        return $restored;
    }

    public function unpublish(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, User $actor): void
    {
        $this->changeLiveStatus($model, $actor, ContentStatus::Draft, 'content.unpublished');
    }

    public function archive(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, User $actor): void
    {
        $this->changeLiveStatus($model, $actor, ContentStatus::Archived, 'content.archived');
    }

    public function openRevision(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, bool $lock = false): ?ContentRevision
    {
        return ContentRevision::query()
            ->whereMorphedTo('revisionable', $model)
            ->open()
            ->latest('version')
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->first();
    }

    private function changeLiveStatus(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, User $actor, ContentStatus $status, string $action): void
    {
        DB::transaction(function () use ($model, $actor, $status, $action) {
            $from = $model->status;
            $snapshotter = ContentType::forModel($model)->snapshotter();
            $this->setLiveStatus($model, $status);
            $this->audit->record($actor, $action, $model, [
                'from' => $from->value,
                'to' => $status->value,
            ], $snapshotter->label($model->getAttributes()));
        });
    }

    /** @param array<string, mixed> $snapshot */
    private function newRevision(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, array $snapshot, User $editor, ?string $summary, int $version): ContentRevision
    {
        $revision = new ContentRevision;
        $revision->revisionable()->associate($model);
        $revision->forceFill([
            'version' => $version,
            'status' => RevisionStatus::Draft,
            'snapshot' => $snapshot,
            'change_summary' => $summary,
            'author_id' => $editor->id,
            'updated_by' => $editor->id,
        ])->save();

        return $revision;
    }

    private function nextVersion(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model): int
    {
        return (int) ContentRevision::query()->whereMorphedTo('revisionable', $model)->max('version') + 1;
    }

    private function isLive(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model): bool
    {
        return $model->status === ContentStatus::Published;
    }

    private function setLiveStatus(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, ContentStatus $status): void
    {
        $model->forceFill(['status' => $status])->save();
    }

    private function lock(ContentRevision $revision): ContentRevision
    {
        return ContentRevision::query()->lockForUpdate()->findOrFail($revision->id);
    }

    private function subject(ContentRevision $revision): Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji
    {
        /** @var Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model */
        $model = $revision->revisionable()->firstOrFail();

        return $model;
    }

    private function label(ContentRevision $revision): string
    {
        $type = ContentType::from($revision->revisionable_type);

        return $type->snapshotter()->label($revision->snapshot);
    }

    /** @param list<RevisionStatus> $allowed */
    private function expectStatus(ContentRevision $revision, array $allowed, string $message): void
    {
        if (! in_array($revision->status, $allowed, true)) {
            throw new WorkflowException($message);
        }
    }

    private function expectNotContributor(ContentRevision $revision, User $reviewer): void
    {
        if ($revision->isContributor($reviewer)) {
            throw new WorkflowException('Bạn không thể tự duyệt bản do chính mình viết hoặc sửa.');
        }
    }
}
