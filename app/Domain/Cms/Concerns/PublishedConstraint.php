<?php

declare(strict_types=1);

namespace App\Domain\Cms\Concerns;

use App\Domain\Cms\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * The one definition of "published": status is published and the publication time has
 * arrived. Used by the published() scope and by relation constraints (withCount, with).
 */
final class PublishedConstraint
{
    /** @param  Builder<*>  $query */
    public static function apply(Builder $query): void
    {
        $query
            ->where($query->qualifyColumn('status'), ContentStatus::Published->value)
            ->where(fn (Builder $q) => $q
                ->whereNull($query->qualifyColumn('published_at'))
                ->orWhere($query->qualifyColumn('published_at'), '<=', now()));
    }
}
