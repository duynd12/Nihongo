<?php

declare(strict_types=1);

namespace App\Domain\Srs\Scheduling;

use App\Domain\Srs\Data\CardSchedule;
use Carbon\CarbonImmutable;

/** "10 phút", "4 ngày", "1,5 tháng": the wait shown under each answer button. */
final class IntervalLabel
{
    public static function for(CardSchedule $next, CarbonImmutable $now): string
    {
        if ($next->state->inSteps()) {
            $minutes = max(1, (int) round($now->diffInSeconds($next->dueAt) / 60));

            return $minutes < 60 ? "{$minutes} phút" : self::number($minutes / 60).' giờ';
        }

        return self::days($next->intervalDays);
    }

    public static function days(int $days): string
    {
        return match (true) {
            $days < 30 => "{$days} ngày",
            $days < 365 => self::number($days / 30).' tháng',
            default => self::number($days / 365).' năm',
        };
    }

    private static function number(float $value): string
    {
        $rounded = round($value, 1);

        return $rounded === floor($rounded)
            ? (string) (int) $rounded
            : str_replace('.', ',', (string) $rounded);
    }
}
