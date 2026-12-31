<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Models;

use App\Domain\Exercise\Enums\AttemptStatus;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One learner's run through an exercise.
 *
 * @property int $id
 * @property int $user_id
 * @property int $exercise_id
 * @property AttemptStatus $status
 * @property int $score
 * @property int $max_score
 * @property CarbonInterface $started_at
 * @property CarbonInterface|null $submitted_at
 * @property-read Exercise $exercise
 * @property-read User $user
 */
#[Guarded(['id'])]
class QuizAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'status' => AttemptStatus::class,
            'score' => 'integer',
            'max_score' => 'integer',
            'started_at' => 'immutable_datetime',
            'submitted_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Exercise, $this> */
    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    /** @return HasMany<QuizAnswer, $this> */
    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function isOpen(): bool
    {
        return $this->status === AttemptStatus::InProgress;
    }
}
