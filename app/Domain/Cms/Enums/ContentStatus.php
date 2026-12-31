<?php

declare(strict_types=1);

namespace App\Domain\Cms\Enums;

/** Editorial workflow state shared by every content root (lesson, grammar point, word…). */
enum ContentStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Bản nháp',
            self::PendingReview => 'Chờ duyệt',
            self::Published => 'Đã xuất bản',
            self::Archived => 'Lưu trữ',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
