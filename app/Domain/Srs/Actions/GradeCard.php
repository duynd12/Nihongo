<?php

declare(strict_types=1);

namespace App\Domain\Srs\Actions;

use App\Domain\Progress\ProgressRecorder;
use App\Domain\Srs\Contracts\Scheduler;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Enums\Rating;
use App\Domain\Srs\Exceptions\CardConflict;
use App\Domain\Srs\Exceptions\CardNotDue;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Models\VocabularyReview;
use App\Domain\Srs\Queries\ReviewQueue;
use App\Domain\Srs\Scheduling\StudyDay;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Records one answer: locks the card, checks it was not graded meanwhile, asks the
 * scheduler for the next state and appends the review log, all in one transaction.
 */
final readonly class GradeCard
{
    public function __construct(
        private Scheduler $scheduler,
        private ReviewQueue $queue,
        private StudyDay $day,
        private ProgressRecorder $progress,
    ) {}

    /** @throws CardConflict|CardNotDue */
    public function handle(int $cardId, Rating $rating, int $expectedReviewCount, ?int $durationMs, CarbonImmutable $now): VocabularyCard
    {
        return DB::transaction(function () use ($cardId, $rating, $expectedReviewCount, $durationMs, $now) {
            /** @var VocabularyCard $card */
            $card = VocabularyCard::query()->lockForUpdate()->findOrFail($cardId);

            if ($card->review_count !== $expectedReviewCount) {
                throw new CardConflict;
            }

            if (! $this->queue->isGradable($card, $now)) {
                throw new CardNotDue;
            }

            $before = $card->schedule();
            $after = $this->scheduler->next($before, $rating, $now, $card->fuzzSeed());

            $card->applySchedule($after);
            $card->review_count++;
            $rating->isSuccess() ? $card->success_count++ : $card->fail_count++;
            if ($before->state === CardState::Review && $rating === Rating::Again) {
                $card->lapses++;
            }
            $card->save();

            VocabularyReview::query()->create([
                'user_vocabulary_progress_id' => $card->id,
                'user_id' => $card->user_id,
                'rating' => $rating,
                'state_before' => $before->state,
                'state_after' => $after->state,
                'reviewed_at' => $now,
                'elapsed_days' => $before->lastReviewedAt === null ? null : max(0, $this->day->daysBetween($before->lastReviewedAt, $now)),
                'prev_interval_days' => $before->intervalDays,
                'new_interval_days' => $after->intervalDays,
                'prev_ease_permille' => $before->easePermille,
                'new_ease_permille' => $after->easePermille,
                'duration_ms' => $durationMs,
            ]);
            $this->progress->reviewed($card->user_id, $now);

            return $card;
        });
    }
}
