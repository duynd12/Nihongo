<?php

declare(strict_types=1);

namespace App\Domain\Srs\Scheduling;

use App\Domain\Srs\Contracts\Scheduler;
use App\Domain\Srs\Data\CardSchedule;
use App\Domain\Srs\Data\SchedulingConfig;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Enums\Rating;
use Carbon\CarbonImmutable;

/**
 * SM-2 as implemented by Anki's v2 scheduler (documented, widely used):
 *
 * - New and learning cards go through short steps in minutes (default 1 and 10). Again
 *   restarts the steps, Hard repeats the current one, Good moves on, and finishing the
 *   steps (or answering Easy) graduates the card to day-based review.
 * - Review cards: Hard = interval × 1.2, Good = interval × ease, Easy = interval × ease ×
 *   1.3, each at least one day longer than the previous answer. Late reviews get credit
 *   for the extra days the learner still remembered (¼, ½ and all of the delay).
 * - Ease starts at 2.5; Hard −0.15, Easy +0.15, Again −0.2, never below 1.3.
 * - Again on a review card is a lapse: it goes back to relearning steps and returns to
 *   review with a shortened interval (lapse multiplier, at least 1 day).
 * - Intervals of 3+ days get a small random fuzz (±25% under a week, ±15% under a month,
 *   ±5% above) so cards learned together spread out. The seed makes it reproducible.
 * - Day intervals are due at the start of a study day in the learner's timezone.
 */
final readonly class Sm2Scheduler implements Scheduler
{
    private const int EASE_STEP_HARD = 150;

    private const int EASE_STEP_EASY = 150;

    private const int EASE_STEP_AGAIN = 200;

    public function __construct(
        private SchedulingConfig $config,
        private StudyDay $day,
    ) {}

    public function next(CardSchedule $card, Rating $rating, CarbonImmutable $now, int $seed): CardSchedule
    {
        return match ($card->state) {
            CardState::New, CardState::Learning => $this->steps($card, $rating, $now, $this->config->learningSteps, relearning: false),
            CardState::Relearning => $this->steps($card, $rating, $now, $this->config->relearningSteps, relearning: true),
            CardState::Review => $this->review($card, $rating, $now, $seed),
        };
    }

    public function preview(CardSchedule $card, CarbonImmutable $now, int $seed): array
    {
        $out = [];
        foreach (Rating::cases() as $rating) {
            $out[$rating->value] = $this->next($card, $rating, $now, $seed);
        }

        return $out;
    }

    /** @param  list<int>  $steps */
    private function steps(CardSchedule $card, Rating $rating, CarbonImmutable $now, array $steps, bool $relearning): CardSchedule
    {
        $state = $relearning ? CardState::Relearning : CardState::Learning;
        $index = $card->state === CardState::New ? 0 : min($card->stepIndex, count($steps) - 1);

        return match ($rating) {
            Rating::Again => $this->inStep($card, $state, 0, $steps[0], $now),
            Rating::Hard => $this->inStep($card, $state, $index, $this->hardDelay($steps, $index), $now),
            Rating::Good => isset($steps[$index + 1])
                ? $this->inStep($card, $state, $index + 1, $steps[$index + 1], $now)
                : $this->graduate($card, $relearning ? max(1, $card->intervalDays) : $this->config->graduatingInterval, $now),
            Rating::Easy => $this->graduate(
                $card,
                $relearning ? max(1, $card->intervalDays) + 1 : $this->config->easyInterval,
                $now,
            ),
        };
    }

    /**
     * Hard repeats the current step. On the first of several steps it waits halfway to the
     * next one; with a single step it waits 1.5× as long (at most a day longer).
     *
     * @param  list<int>  $steps
     */
    private function hardDelay(array $steps, int $index): float
    {
        if ($index === 0 && count($steps) > 1) {
            return ($steps[0] + $steps[1]) / 2;
        }

        if ($index === 0) {
            return min($steps[0] * 1.5, $steps[0] + 1440);
        }

        return $steps[$index] ?? $steps[0];
    }

    private function inStep(CardSchedule $card, CardState $state, int $index, float $minutes, CarbonImmutable $now): CardSchedule
    {
        return new CardSchedule(
            state: $state,
            stepIndex: $index,
            intervalDays: $card->intervalDays,
            easePermille: $card->easePermille,
            dueAt: $now->addSeconds((int) round($minutes * 60)),
            lastReviewedAt: $now,
        );
    }

    private function graduate(CardSchedule $card, int $days, CarbonImmutable $now, ?int $easePermille = null): CardSchedule
    {
        $days = min(max(1, $days), $this->config->maximumInterval);

        return new CardSchedule(
            state: CardState::Review,
            stepIndex: 0,
            intervalDays: $days,
            easePermille: $easePermille ?? $card->easePermille,
            dueAt: $this->day->startAfter($now, $days),
            lastReviewedAt: $now,
        );
    }

    private function review(CardSchedule $card, Rating $rating, CarbonImmutable $now, int $seed): CardSchedule
    {
        $current = max(1, $card->intervalDays);
        $minEase = (int) round($this->config->minimumEase * 1000);

        if ($rating === Rating::Again) {
            $lapsed = (int) round($current * $this->config->lapseMultiplier);

            return new CardSchedule(
                state: CardState::Relearning,
                stepIndex: 0,
                intervalDays: min(max(1, $lapsed), $this->config->maximumInterval),
                easePermille: max($minEase, $card->easePermille - self::EASE_STEP_AGAIN),
                dueAt: $now->addMinutes($this->config->relearningSteps[0]),
                lastReviewedAt: $now,
            );
        }

        [$hard, $good, $easy] = $this->reviewIntervals($card, $current, $now, $seed);

        return match ($rating) {
            Rating::Hard => $this->graduate($card, $hard, $now, max($minEase, $card->easePermille - self::EASE_STEP_HARD)),
            Rating::Good => $this->graduate($card, $good, $now),
            Rating::Easy => $this->graduate($card, $easy, $now, $card->easePermille + self::EASE_STEP_EASY),
        };
    }

    /**
     * The three passing intervals together, so they stay strictly increasing after fuzz.
     *
     * @return array{0: int, 1: int, 2: int}
     */
    private function reviewIntervals(CardSchedule $card, int $current, CarbonImmutable $now, int $seed): array
    {
        $late = max(0, $this->day->daysBetween($card->dueAt, $now));
        $ease = $card->ease();

        $hard = max($current + 1, (int) round(($current + intdiv($late, 4)) * $this->config->hardMultiplier));
        $good = max($hard + 1, (int) round(($current + intdiv($late, 2)) * $ease));
        $easy = max($good + 1, (int) round(($current + $late) * $ease * $this->config->easyBonus));

        // Fuzz never brings a passing answer back to (or below) the current interval.
        $hard = max($current + 1, $this->fuzz($hard, $seed));
        $good = max($hard + 1, $this->fuzz($good, $seed + 1));
        $easy = max($good + 1, $this->fuzz($easy, $seed + 2));

        $max = $this->config->maximumInterval;

        return [min($hard, $max), min($good, $max), min($easy, $max)];
    }

    private function fuzz(int $interval, int $seed): int
    {
        if ($interval < 2) {
            return $interval;
        }

        if ($interval === 2) {
            [$low, $high] = [2, 3];
        } else {
            $spread = match (true) {
                $interval < 7 => (int) ($interval * 0.25),
                $interval < 30 => max(2, (int) ($interval * 0.15)),
                default => max(4, (int) ($interval * 0.05)),
            };
            $spread = max(1, $spread);
            [$low, $high] = [$interval - $spread, $interval + $spread];
        }

        return $low + (crc32((string) $seed) % ($high - $low + 1));
    }
}
