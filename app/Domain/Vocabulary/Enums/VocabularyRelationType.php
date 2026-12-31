<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Enums;

enum VocabularyRelationType: string
{
    case Synonym = 'synonym';
    case Antonym = 'antonym';
    case Related = 'related';
    case Counterpart = 'counterpart';

    public function label(): string
    {
        return match ($this) {
            self::Synonym => 'Đồng nghĩa',
            self::Antonym => 'Trái nghĩa',
            self::Related => 'Liên quan',
            self::Counterpart => 'Cặp từ',
        };
    }
}
