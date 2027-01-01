<?php

use App\Domain\Progress\Streak;
use App\Domain\Srs\Scheduling\StudyDay;
use Carbon\CarbonImmutable;

it('counts consecutive days ending today', function () {
    $s = Streak::from(['2026-03-08', '2026-03-09', '2026-03-10'], '2026-03-10');

    expect($s->current)->toBe(3)->and($s->longest)->toBe(3)->and($s->activeToday)->toBeTrue();
});

it('keeps the streak alive until today is over', function () {
    $s = Streak::from(['2026-03-08', '2026-03-09'], '2026-03-10');

    expect($s->current)->toBe(2)->and($s->activeToday)->toBeFalse();
});

it('breaks after a missed day but remembers the longest run', function () {
    $s = Streak::from(['2026-03-01', '2026-03-02', '2026-03-03', '2026-03-04', '2026-03-07', '2026-03-08'], '2026-03-10');

    expect($s->current)->toBe(0)->and($s->longest)->toBe(4);
});

it('handles no activity, duplicates, unsorted input and month ends', function () {
    expect(Streak::from([], '2026-03-10')->toArray())->toBe(['current' => 0, 'longest' => 0, 'active_today' => false]);

    $s = Streak::from(['2026-03-01', '2026-02-28', '2026-03-01', '2026-02-27'], '2026-03-01');
    expect($s->current)->toBe(3);
});

it('ignores days after today (a clock change cannot inflate it)', function () {
    expect(Streak::from(['2026-03-10', '2026-03-11'], '2026-03-10')->current)->toBe(1);
});

it('names the study day by its local date, rolling over at 04:00 in Vietnam', function () {
    $day = new StudyDay('Asia/Ho_Chi_Minh', 4);

    // 20:30 UTC = 03:30 local on the 11th: still the 10th's study day.
    expect($day->date(CarbonImmutable::parse('2026-03-10 20:30', 'UTC')))->toBe('2026-03-10')
        // 21:00 UTC = 04:00 local: a new day.
        ->and($day->date(CarbonImmutable::parse('2026-03-10 21:00', 'UTC')))->toBe('2026-03-11')
        // 23:59 local on the 10th.
        ->and($day->date(CarbonImmutable::parse('2026-03-10 16:59', 'UTC')))->toBe('2026-03-10');
});
