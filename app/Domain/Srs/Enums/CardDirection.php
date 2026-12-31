<?php

declare(strict_types=1);

namespace App\Domain\Srs\Enums;

/**
 * Each word gets one card per direction, scheduled independently: recognising a word
 * (Japanese → Vietnamese) is much easier than recalling it (Vietnamese → Japanese).
 */
enum CardDirection: string
{
    case JapaneseToVietnamese = 'ja_vi';
    case VietnameseToJapanese = 'vi_ja';

    public function label(): string
    {
        return match ($this) {
            self::JapaneseToVietnamese => 'Nhật → Việt',
            self::VietnameseToJapanese => 'Việt → Nhật',
        };
    }
}
