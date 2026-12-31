<?php

declare(strict_types=1);

namespace App\Domain\Cms\Enums;

/**
 * Lifecycle of one revision. At most one revision per content item is "open"
 * (draft, pending review or rejected) at a time.
 */
enum RevisionStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Rejected = 'rejected';
    case Published = 'published';
    case Superseded = 'superseded';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Bản nháp',
            self::PendingReview => 'Chờ duyệt',
            self::Rejected => 'Cần sửa lại',
            self::Published => 'Đã xuất bản',
            self::Superseded => 'Phiên bản cũ',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, self::open(), true);
    }

    /** @return list<self> */
    public static function open(): array
    {
        return [self::Draft, self::PendingReview, self::Rejected];
    }
}
