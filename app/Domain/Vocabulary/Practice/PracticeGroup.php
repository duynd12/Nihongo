<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Practice;

enum PracticeGroup: string
{
    case Words = 'tu-vung';
    case Listening = 'nghe';
    case Speaking = 'phat-am';

    public function label(): string
    {
        return match ($this) {
            self::Words => 'Từ vựng',
            self::Listening => 'Luyện nghe',
            self::Speaking => 'Phát âm',
        };
    }
}
