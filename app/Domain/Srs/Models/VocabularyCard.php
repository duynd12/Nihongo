<?php

declare(strict_types=1);

namespace App\Domain\Srs\Models;

use App\Domain\Srs\Data\CardSchedule;
use App\Domain\Srs\Enums\CardDirection;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A learner's SRS card for one word in one direction.
 *
 * @property int $id
 * @property int $user_id
 * @property int $vocabulary_id
 * @property CardDirection $direction
 * @property CardState $state
 * @property int $step_index
 * @property int $interval_days
 * @property int $ease_permille
 * @property CarbonImmutable $due_at
 * @property CarbonImmutable|null $last_reviewed_at
 * @property int $success_count
 * @property int $fail_count
 * @property int $lapses
 * @property int $review_count
 * @property CarbonImmutable|null $suspended_at
 * @property-read Vocabulary $vocabulary
 * @property-read User $user
 */
#[Table('user_vocabulary_progress')]
#[Fillable(['user_id', 'vocabulary_id', 'direction', 'state', 'ease_permille', 'due_at'])]
class VocabularyCard extends Model
{
    protected function casts(): array
    {
        return [
            'direction' => CardDirection::class,
            'state' => CardState::class,
            'due_at' => 'immutable_datetime',
            'last_reviewed_at' => 'immutable_datetime',
            'suspended_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Vocabulary, $this> */
    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }

    /** @return HasMany<VocabularyReview, $this> */
    public function reviews(): HasMany
    {
        return $this->hasMany(VocabularyReview::class, 'user_vocabulary_progress_id');
    }

    public function schedule(): CardSchedule
    {
        return new CardSchedule(
            state: $this->state,
            stepIndex: $this->step_index,
            intervalDays: $this->interval_days,
            easePermille: $this->ease_permille,
            dueAt: $this->due_at,
            lastReviewedAt: $this->last_reviewed_at,
        );
    }

    public function applySchedule(CardSchedule $schedule): void
    {
        $this->state = $schedule->state;
        $this->step_index = $schedule->stepIndex;
        $this->interval_days = $schedule->intervalDays;
        $this->ease_permille = $schedule->easePermille;
        $this->due_at = $schedule->dueAt;
        $this->last_reviewed_at = $schedule->lastReviewedAt;
    }

    /** Reproducible per card and answer, so the fuzz shown on a button is the fuzz applied. */
    public function fuzzSeed(): int
    {
        return crc32("{$this->id}:{$this->review_count}");
    }

    public function isMastered(): bool
    {
        return $this->state === CardState::Review && $this->interval_days >= (int) config('srs.mastered_interval_days');
    }
}
