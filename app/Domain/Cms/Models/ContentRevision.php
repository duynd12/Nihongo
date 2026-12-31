<?php

declare(strict_types=1);

namespace App\Domain\Cms\Models;

use App\Domain\Cms\Enums\RevisionStatus;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property string $revisionable_type
 * @property int $revisionable_id
 * @property int $version
 * @property RevisionStatus $status
 * @property array<string, mixed> $snapshot
 * @property string|null $change_summary
 * @property int|null $author_id
 * @property int|null $updated_by
 * @property int|null $reviewer_id
 * @property string|null $review_note
 * @property CarbonInterface|null $submitted_at
 * @property CarbonInterface|null $reviewed_at
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class ContentRevision extends Model
{
    /** Revisions are only written by ContentWorkflow, never mass-assigned from requests. */
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'status' => RevisionStatus::class,
            'snapshot' => 'array',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /** @return MorphTo<Model, $this> */
    public function revisionable(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<User, $this> */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function open(Builder $query): void
    {
        $query->whereIn('status', RevisionStatus::open());
    }

    /**
     * Four-eyes rule: whoever wrote or last changed a revision may not approve it.
     */
    public function isContributor(User $user): bool
    {
        return $this->author_id === $user->id || $this->updated_by === $user->id;
    }
}
