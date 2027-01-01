<?php

declare(strict_types=1);

namespace App\Domain\Progress;

use Carbon\CarbonImmutable;

/**
 * Streaks from the study days a learner was active on. A streak still counts while
 * today is not over: studying yesterday but not yet today keeps it alive.
 */
final readonly class Streak
{
    public function __construct(
        public int $current,
        public int $longest,
        public bool $activeToday,
    ) {}

    /** @param  array<int, string>  $dates  active study days (Y-m-d), any order */
    public static function from(array $dates, string $today): self
    {
        $days = array_values(array_unique(array_filter($dates, fn (string $d) => $d <= $today)));
        sort($days);

        $longest = 0;
        $run = 0;
        $previous = null;
        foreach ($days as $day) {
            $run = $previous !== null && self::next($previous) === $day ? $run + 1 : 1;
            $longest = max($longest, $run);
            $previous = $day;
        }

        $last = $previous;
        $activeToday = $last === $today;
        $alive = $activeToday || ($last !== null && self::next($last) === $today);

        return new self($alive ? $run : 0, $longest, $activeToday);
    }

    private static function next(string $date): string
    {
        return CarbonImmutable::parse($date)->addDay()->toDateString();
    }

    /** @return array{current: int, longest: int, active_today: bool} */
    public function toArray(): array
    {
        return ['current' => $this->current, 'longest' => $this->longest, 'active_today' => $this->activeToday];
    }
}
