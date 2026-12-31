<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Cms\Enums\RevisionStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Identity\Enums\Permission;
use App\Models\User;

final class ContentRevisionPolicy
{
    public function submit(User $user, ContentRevision $revision): bool
    {
        return $user->can(Permission::SubmitContent->value)
            && in_array($revision->status, [RevisionStatus::Draft, RevisionStatus::Rejected], true);
    }

    /** Four-eyes: the author or last editor of a revision never approves it. */
    public function publish(User $user, ContentRevision $revision): bool
    {
        return $user->can(Permission::PublishContent->value)
            && $revision->status === RevisionStatus::PendingReview
            && ! $revision->isContributor($user);
    }

    public function reject(User $user, ContentRevision $revision): bool
    {
        return $this->publish($user, $revision);
    }

    public function restore(User $user, ContentRevision $revision): bool
    {
        return $user->can(Permission::RestoreRevision->value) && ! $revision->status->isOpen();
    }
}
