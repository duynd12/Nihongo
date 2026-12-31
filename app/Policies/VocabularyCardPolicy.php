<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Identity\Enums\Permission;
use App\Domain\Srs\Models\VocabularyCard;
use App\Models\User;

/** A card belongs to one learner; nobody else may see or grade it, staff included. */
final class VocabularyCardPolicy
{
    public function update(User $user, VocabularyCard $card): bool
    {
        return $card->user_id === $user->id && $user->can(Permission::TrackProgress->value);
    }
}
