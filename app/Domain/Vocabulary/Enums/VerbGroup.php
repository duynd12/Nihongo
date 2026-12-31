<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Enums;

/** Verb conjugation groups as taught to beginners (Group I = godan, II = ichidan, III = irregular). */
enum VerbGroup: string
{
    case One = '1';
    case Two = '2';
    case Three = '3';

    public function label(): string
    {
        return match ($this) {
            self::One => 'Nhóm I',
            self::Two => 'Nhóm II',
            self::Three => 'Nhóm III',
        };
    }
}
