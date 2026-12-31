<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Enums;

enum ExerciseKind: string
{
    /** Feedback right after each answer. */
    case Practice = 'practice';

    /** Answers are checked together at the end, like a test. */
    case Quiz = 'quiz';

    public function label(): string
    {
        return match ($this) {
            self::Practice => 'Luyện tập',
            self::Quiz => 'Kiểm tra',
        };
    }
}
