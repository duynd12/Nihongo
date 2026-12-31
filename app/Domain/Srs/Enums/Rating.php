<?php

declare(strict_types=1);

namespace App\Domain\Srs\Enums;

/** The learner's answer after seeing the back of a card. */
enum Rating: string
{
    case Again = 'again';
    case Hard = 'hard';
    case Good = 'good';
    case Easy = 'easy';

    public function label(): string
    {
        return match ($this) {
            self::Again => 'Quên',
            self::Hard => 'Khó',
            self::Good => 'Được',
            self::Easy => 'Dễ',
        };
    }

    public function isSuccess(): bool
    {
        return $this !== self::Again;
    }
}
