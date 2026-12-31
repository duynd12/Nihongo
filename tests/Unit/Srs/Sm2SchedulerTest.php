<?php

use App\Domain\Srs\Data\CardSchedule;
use App\Domain\Srs\Data\SchedulingConfig;
use App\Domain\Srs\Enums\CardState;
use App\Domain\Srs\Enums\Rating;
use App\Domain\Srs\Scheduling\IntervalLabel;
use App\Domain\Srs\Scheduling\Sm2Scheduler;
use App\Domain\Srs\Scheduling\StudyDay;
use Carbon\CarbonImmutable;
use Tests\TestCase;

uses(TestCase::class);

// 10:00 in Hà Nội (UTC+7). The next study day starts at 04:00 local = 21:00 UTC today.
const SRS_NOW = '2026-03-10 03:00:00';
const SRS_TOMORROW_START = '2026-03-10 21:00:00';

function srs(?SchedulingConfig $config = null): Sm2Scheduler
{
    return new Sm2Scheduler($config ?? new SchedulingConfig, new StudyDay('Asia/Ho_Chi_Minh', 4));
}

function now_utc(string $at = SRS_NOW): CarbonImmutable
{
    return CarbonImmutable::parse($at, 'UTC');
}

function reviewCard(int $interval, int $ease = 2500, ?CarbonImmutable $due = null): CardSchedule
{
    return new CardSchedule(CardState::Review, 0, $interval, $ease, $due ?? now_utc(), now_utc()->subDays($interval));
}

describe('new and learning cards', function () {
    it('restarts the first step on Again', function () {
        $next = srs()->next(CardSchedule::fresh(2500, now_utc()), Rating::Again, now_utc(), 1);

        expect($next->state)->toBe(CardState::Learning)
            ->and($next->stepIndex)->toBe(0)
            ->and($next->dueAt->equalTo(now_utc()->addMinute()))->toBeTrue();
    });

    it('waits halfway between the first two steps on Hard', function () {
        $next = srs()->next(CardSchedule::fresh(2500, now_utc()), Rating::Hard, now_utc(), 1);

        expect($next->dueAt->diffInSeconds(now_utc(), true))->toEqual(330.0);
    });

    it('moves to the next step on Good, then graduates to one day', function () {
        $step = srs()->next(CardSchedule::fresh(2500, now_utc()), Rating::Good, now_utc(), 1);

        expect($step->state)->toBe(CardState::Learning)
            ->and($step->stepIndex)->toBe(1)
            ->and($step->dueAt->equalTo(now_utc()->addMinutes(10)))->toBeTrue();

        $later = now_utc()->addMinutes(10);
        $graduated = srs()->next($step, Rating::Good, $later, 1);

        expect($graduated->state)->toBe(CardState::Review)
            ->and($graduated->intervalDays)->toBe(1)
            ->and($graduated->easePermille)->toBe(2500)
            ->and($graduated->dueAt->toDateTimeString())->toBe(SRS_TOMORROW_START);
    });

    it('graduates straight to the easy interval on Easy', function () {
        $next = srs()->next(CardSchedule::fresh(2500, now_utc()), Rating::Easy, now_utc(), 1);

        expect($next->state)->toBe(CardState::Review)
            ->and($next->intervalDays)->toBe(4)
            ->and($next->dueAt->toDateTimeString())->toBe('2026-03-13 21:00:00');
    });

    it('waits 1.5× the step on Hard when there is a single step', function () {
        $config = new SchedulingConfig(learningSteps: [10]);
        $next = srs($config)->next(CardSchedule::fresh(2500, now_utc()), Rating::Hard, now_utc(), 1);

        expect($next->dueAt->diffInMinutes(now_utc(), true))->toEqual(15.0);
    });
});

describe('review cards', function () {
    it('grows intervals in the order Hard < Good < Easy and adjusts ease', function () {
        $card = reviewCard(10);
        $preview = srs()->preview($card, now_utc(), 7);

        expect($preview['hard']->intervalDays)->toBeGreaterThanOrEqual(10)->toBeLessThanOrEqual(14)
            ->and($preview['good']->intervalDays)->toBeGreaterThanOrEqual(22)->toBeLessThanOrEqual(28)
            ->and($preview['easy']->intervalDays)->toBeGreaterThan($preview['good']->intervalDays)
            ->and($preview['hard']->intervalDays)->toBeLessThan($preview['good']->intervalDays)
            ->and($preview['hard']->easePermille)->toBe(2350)
            ->and($preview['good']->easePermille)->toBe(2500)
            ->and($preview['easy']->easePermille)->toBe(2650);
    });

    it('sends a forgotten card to relearning with a shorter interval and lower ease', function () {
        $next = srs()->next(reviewCard(30), Rating::Again, now_utc(), 1);

        expect($next->state)->toBe(CardState::Relearning)
            ->and($next->intervalDays)->toBe(1)
            ->and($next->easePermille)->toBe(2300)
            ->and($next->dueAt->equalTo(now_utc()->addMinutes(10)))->toBeTrue();
    });

    it('keeps part of the interval after a lapse when configured', function () {
        $next = srs(new SchedulingConfig(lapseMultiplier: 0.5))->next(reviewCard(30), Rating::Again, now_utc(), 1);

        expect($next->intervalDays)->toBe(15);
    });

    it('returns from relearning to review with the lapse interval', function () {
        $relearning = new CardSchedule(CardState::Relearning, 0, 3, 2300, now_utc(), now_utc());

        $good = srs()->next($relearning, Rating::Good, now_utc(), 1);
        $easy = srs()->next($relearning, Rating::Easy, now_utc(), 1);
        $again = srs()->next($relearning, Rating::Again, now_utc(), 1);

        expect($good->state)->toBe(CardState::Review)
            ->and($good->intervalDays)->toBe(3)
            ->and($easy->intervalDays)->toBe(4)
            ->and($again->state)->toBe(CardState::Relearning)
            ->and($again->intervalDays)->toBe(3);
    });

    it('never lets ease fall below the minimum', function () {
        $card = reviewCard(10, ease: 1300);

        expect(srs()->next($card, Rating::Hard, now_utc(), 1)->easePermille)->toBe(1300)
            ->and(srs()->next($card, Rating::Again, now_utc(), 1)->easePermille)->toBe(1300);
    });

    it('caps intervals at the maximum', function () {
        $config = new SchedulingConfig(maximumInterval: 100);
        $preview = srs($config)->preview(reviewCard(90), now_utc(), 1);

        expect($preview['good']->intervalDays)->toBe(100)
            ->and($preview['easy']->intervalDays)->toBe(100);
    });

    it('credits a late review for the days the word was still remembered', function () {
        $onTime = srs()->next(reviewCard(10), Rating::Good, now_utc(), 3);
        $late = srs()->next(reviewCard(10, due: now_utc()->subDays(10)), Rating::Good, now_utc(), 3);

        expect($late->intervalDays)->toBeGreaterThan($onTime->intervalDays);
    });

    it('is deterministic for the same seed and spreads intervals across seeds', function () {
        $card = reviewCard(20);
        $a = srs()->next($card, Rating::Good, now_utc(), 42);
        $b = srs()->next($card, Rating::Good, now_utc(), 42);

        $spread = collect(range(1, 60))
            ->map(fn (int $seed) => srs()->next($card, Rating::Good, now_utc(), $seed)->intervalDays)
            ->unique();

        expect($a->intervalDays)->toBe($b->intervalDays)
            ->and($spread->count())->toBeGreaterThan(1)
            // 20 × 2.5 = 50 days, fuzz ±5% (at least 4 days) => 46–54.
            ->and($spread->min())->toBeGreaterThanOrEqual(46)
            ->and($spread->max())->toBeLessThanOrEqual(54);
    });

    it('keeps passing answers strictly increasing for any interval, ease and seed', function () {
        foreach ([1, 2, 3, 6, 7, 15, 29, 30, 200, 1000] as $interval) {
            foreach ([1300, 1800, 2500, 3200] as $ease) {
                foreach (range(1, 15) as $seed) {
                    $p = srs()->preview(reviewCard($interval, $ease), now_utc(), $seed);

                    expect($p['hard']->intervalDays)->toBeGreaterThan($interval)
                        ->and($p['good']->intervalDays)->toBeGreaterThan($p['hard']->intervalDays)
                        ->and($p['easy']->intervalDays)->toBeGreaterThan($p['good']->intervalDays);
                }
            }
        }
    });
});

describe('study days', function () {
    it('counts the early morning as the previous study day', function () {
        $day = new StudyDay('Asia/Ho_Chi_Minh', 4);

        // 03:30 local on 11 March still belongs to the study day of 10 March.
        $lateNight = CarbonImmutable::parse('2026-03-10 20:30:00', 'UTC');

        expect($day->start($lateNight)->toDateTimeString())->toBe('2026-03-09 21:00:00')
            ->and($day->daysBetween(now_utc(), $lateNight))->toBe(0)
            ->and($day->daysBetween(now_utc(), $lateNight->addHour()))->toBe(1)
            ->and($day->startAfter(now_utc(), 1)->toDateTimeString())->toBe(SRS_TOMORROW_START);
    });

    it('makes a one-day card reviewed late at night due the next morning, not in a few hours', function () {
        // 23:00 local: tomorrow 04:00 is only five hours away, but it is the next study day.
        $night = CarbonImmutable::parse('2026-03-10 16:00:00', 'UTC');
        $next = srs()->next(new CardSchedule(CardState::Learning, 1, 0, 2500, $night, $night), Rating::Good, $night, 1);

        expect($next->dueAt->toDateTimeString())->toBe(SRS_TOMORROW_START);
    });
});

describe('labels and settings', function () {
    it('formats waits in Vietnamese', function () {
        expect(IntervalLabel::days(1))->toBe('1 ngày')
            ->and(IntervalLabel::days(29))->toBe('29 ngày')
            ->and(IntervalLabel::days(45))->toBe('1,5 tháng')
            ->and(IntervalLabel::days(60))->toBe('2 tháng')
            ->and(IntervalLabel::days(730))->toBe('2 năm');

        $learning = new CardSchedule(CardState::Learning, 1, 0, 2500, now_utc()->addMinutes(10), now_utc());
        expect(IntervalLabel::for($learning, now_utc()))->toBe('10 phút');
    });

    it('rejects inconsistent settings', function (array $args) {
        new SchedulingConfig(...$args);
    })->throws(InvalidArgumentException::class)->with([
        'no steps' => [['learningSteps' => []]],
        'zero step' => [['relearningSteps' => [0]]],
        'easy shorter than graduating' => [['graduatingInterval' => 5, 'easyInterval' => 2]],
        'ease below one' => [['minimumEase' => 0.5]],
    ]);

    it('reads the shipped config', function () {
        expect(SchedulingConfig::fromConfig()->learningSteps)->toBe([1, 10]);
    });
});
