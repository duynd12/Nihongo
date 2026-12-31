<?php

declare(strict_types=1);

namespace App\Domain\Srs\Enums;

enum CardState: string
{
    /** Added, never reviewed. */
    case New = 'new';
    /** Being learned in short steps (minutes). */
    case Learning = 'learning';
    /** Graduated: scheduled in days. */
    case Review = 'review';
    /** Forgotten during review: short steps again before returning to review. */
    case Relearning = 'relearning';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Mới',
            self::Learning => 'Đang học',
            self::Review => 'Đang ôn',
            self::Relearning => 'Học lại',
        };
    }

    public function inSteps(): bool
    {
        return $this === self::Learning || $this === self::Relearning;
    }
}
