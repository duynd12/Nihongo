<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Practice;

enum PracticeMode: string
{
    case JapaneseToVietnamese = 'nhat-viet';
    case VietnameseToJapanese = 'viet-nhat';
    case Audio = 'nghe';
    case Image = 'hinh-anh';
    case Sentence = 'dien-cau';
    case Flashcard = 'the-nho';

    public function label(): string
    {
        return match ($this) {
            self::JapaneseToVietnamese => 'Nhật → Việt',
            self::VietnameseToJapanese => 'Việt → Nhật',
            self::Audio => 'Nghe và chọn từ',
            self::Image => 'Nhìn hình chọn từ',
            self::Sentence => 'Điền từ vào câu',
            self::Flashcard => 'Thẻ ghi nhớ',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::JapaneseToVietnamese => 'Xem từ tiếng Nhật, chọn nghĩa tiếng Việt.',
            self::VietnameseToJapanese => 'Xem nghĩa tiếng Việt, chọn từ tiếng Nhật.',
            self::Audio => 'Nghe cách đọc, chọn đúng từ.',
            self::Image => 'Xem hình minh hoạ, chọn đúng từ.',
            self::Sentence => 'Chọn từ còn thiếu trong câu ví dụ.',
            self::Flashcard => 'Lật thẻ để xem nghĩa và tự kiểm tra.',
        };
    }
}
