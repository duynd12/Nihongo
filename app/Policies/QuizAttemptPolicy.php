<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Exercise\Models\QuizAttempt;
use App\Models\User;

/** Attempts are private: only their owner may answer, finish or see them. */
final class QuizAttemptPolicy
{
    public function update(User $user, QuizAttempt $attempt): bool
    {
        return $attempt->user_id === $user->id;
    }
}
