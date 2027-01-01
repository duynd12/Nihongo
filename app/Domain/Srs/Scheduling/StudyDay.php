<?php

declare(strict_types=1);

namespace App\Domain\Srs\Scheduling;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Study days in the learner's timezone, rolling over at a fixed hour (04:00 by default).
 * Day-based intervals are due at the start of a study day, so "due in 1 day" means
 * "from 04:00 tomorrow", whatever time the card was reviewed.
 */
final readonly class StudyDay
{
    public function __construct(
        private string $timezone = 'Asia/Ho_Chi_Minh',
        private int $startsAtHour = 4,
    ) {}

    public static function fromConfig(): self
    {
        return new self((string) config('srs.timezone'), (int) config('srs.day_starts_at_hour'));
    }

    /** When the study day containing $moment began, in UTC. */
    public function start(CarbonInterface $moment): CarbonImmutable
    {
        $local = CarbonImmutable::instance($moment)->setTimezone($this->timezone);
        $start = $local->setTime($this->startsAtHour, 0);

        if ($local->lessThan($start)) {
            $start = $start->subDay();
        }

        return $start->utc();
    }

    /** The local calendar date naming the study day containing $moment (Y-m-d): 02:00 on the 5th is the 4th. */
    public function date(CarbonInterface $moment): string
    {
        return $this->start($moment)->setTimezone($this->timezone)->toDateString();
    }

    /** The start of the study day $days after the one containing $moment, in UTC. */
    public function startAfter(CarbonInterface $moment, int $days): CarbonImmutable
    {
        // Add calendar days in local time so a DST shift (in timezones that have one) never moves the hour.
        return $this->start($moment)->setTimezone($this->timezone)->addDays($days)->utc();
    }

    /** Whole study days from $from to $to (0 when both fall on the same study day). */
    public function daysBetween(CarbonInterface $from, CarbonInterface $to): int
    {
        $a = $this->start($from)->setTimezone($this->timezone)->startOfDay();
        $b = $this->start($to)->setTimezone($this->timezone)->startOfDay();

        return (int) round($a->diffInDays($b, false));
    }
}
