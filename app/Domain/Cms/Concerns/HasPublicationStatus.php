<?php

declare(strict_types=1);

namespace App\Domain\Cms\Concerns;

use App\Domain\Cms\Enums\ContentStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * Status handling for content roots. "Published" means status = published AND the
 * publication time has arrived; this scope is the single definition used by every
 * public query, so drafts can never leak through a forgotten where clause.
 *
 * @property ContentStatus $status
 * @property CarbonInterface|null $published_at
 */
trait HasPublicationStatus
{
    public function initializeHasPublicationStatus(): void
    {
        $this->mergeCasts([
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
        ]);
    }

    /** @param  Builder<static>  $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        PublishedConstraint::apply($query);
    }

    public function isPublished(): bool
    {
        return $this->status === ContentStatus::Published
            && ($this->published_at === null || $this->published_at->lte(now()));
    }

    /** Workflow transitions go through explicit methods, never through mass assignment. */
    public function markPublished(?CarbonInterface $at = null): static
    {
        $this->forceFill([
            'status' => ContentStatus::Published,
            'published_at' => $at ?? $this->published_at ?? now(),
        ]);

        return $this;
    }
}
