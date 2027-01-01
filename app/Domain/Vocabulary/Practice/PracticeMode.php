<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Practice;

enum PracticeMode: string
{
    case JapaneseToVietnamese = 'nhat-viet';
    case VietnameseToJapanese = 'viet-nhat';
    case Image = 'hinh-anh';
    case Sentence = 'dien-cau';
    case Flashcard = 'the-nho';
    case Audio = 'nghe';
    case AudioMeaning = 'nghe-nghia';
    case AudioSentence = 'nghe-cau';
    case Dictation = 'nghe-viet';
    case SpeakWord = 'phat-am';
    case SpeakSentence = 'phat-am-cau';

    public function label(): string
    {
        return match ($this) {
            self::JapaneseToVietnamese => 'Nhật → Việt',
            self::VietnameseToJapanese => 'Việt → Nhật',
            self::Image => 'Nhìn hình chọn từ',
            self::Sentence => 'Điền từ vào câu',
            self::Flashcard => 'Thẻ ghi nhớ',
            self::Audio => 'Nghe chọn từ',
            self::AudioMeaning => 'Nghe chọn nghĩa',
            self::AudioSentence => 'Nghe câu',
            self::Dictation => 'Nghe và viết lại',
            self::SpeakWord => 'Đọc từ',
            self::SpeakSentence => 'Đọc câu',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::JapaneseToVietnamese => 'Xem từ tiếng Nhật, chọn nghĩa tiếng Việt.',
            self::VietnameseToJapanese => 'Xem nghĩa tiếng Việt, chọn từ tiếng Nhật.',
            self::Image => 'Xem hình minh hoạ, chọn đúng từ.',
            self::Sentence => 'Chọn từ còn thiếu trong câu ví dụ.',
            self::Flashcard => 'Lật thẻ để xem nghĩa và tự kiểm tra.',
            self::Audio => 'Nghe cách đọc, chọn đúng từ.',
            self::AudioMeaning => 'Nghe cách đọc, chọn nghĩa tiếng Việt.',
            self::AudioSentence => 'Nghe cả câu, chọn câu dịch đúng.',
            self::Dictation => 'Nghe một từ rồi gõ lại bằng kana hoặc romaji.',
            self::SpeakWord => 'Nghe mẫu, thu âm giọng mình rồi so sánh.',
            self::SpeakSentence => 'Nghe câu mẫu, đọc theo rồi so sánh.',
        };
    }

    /** Which of the three practice tabs the mode belongs to. */
    public function group(): PracticeGroup
    {
        return match ($this) {
            self::Audio, self::AudioMeaning, self::AudioSentence, self::Dictation => PracticeGroup::Listening,
            self::SpeakWord, self::SpeakSentence => PracticeGroup::Speaking,
            default => PracticeGroup::Words,
        };
    }

    /** Modes about whole example sentences instead of single words. */
    public function usesSentences(): bool
    {
        return in_array($this, [self::AudioSentence, self::SpeakSentence], true);
    }

    /** Multiple choice needs wrong options from other words or sentences. */
    public function needsOptions(): bool
    {
        return ! in_array($this, [self::Flashcard, self::Dictation, self::SpeakWord, self::SpeakSentence], true);
    }
}
