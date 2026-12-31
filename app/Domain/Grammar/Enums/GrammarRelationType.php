<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Enums;

enum GrammarRelationType: string
{
    case Related = 'related';
    case Prerequisite = 'prerequisite';
    case Contrast = 'contrast';

    public function label(): string
    {
        return match ($this) {
            self::Related => 'Liên quan',
            self::Prerequisite => 'Cần học trước',
            self::Contrast => 'Dễ nhầm lẫn',
        };
    }
}
