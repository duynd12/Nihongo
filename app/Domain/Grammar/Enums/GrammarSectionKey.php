<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Enums;

/**
 * The fixed teaching structure every grammar lesson follows, in display order.
 * Headings are the questions a beginner asks.
 */
enum GrammarSectionKey: string
{
    case Meaning = 'meaning';
    case Purpose = 'purpose';
    case Formation = 'formation';
    case Components = 'components';
    case Particles = 'particles';
    case Usage = 'usage';
    case Comparison = 'comparison';
    case Mistakes = 'mistakes';
    case Practice = 'practice';

    public function heading(): string
    {
        return match ($this) {
            self::Meaning => 'Mẫu ngữ pháp này có nghĩa là gì?',
            self::Purpose => 'Vì sao lại dùng mẫu này?',
            self::Formation => 'Cách tạo câu',
            self::Components => 'Mỗi thành phần có ý nghĩa gì?',
            self::Particles => 'Trợ từ hoạt động thế nào trong câu?',
            self::Usage => 'Khi nào nên dùng?',
            self::Comparison => 'Khác gì với mẫu tương tự?',
            self::Mistakes => 'Lỗi người mới học hay mắc',
            self::Practice => 'Luyện tập',
        };
    }

    public function position(): int
    {
        return (int) array_search($this, self::cases(), true) + 1;
    }

    /**
     * Sections a grammar point must have written before it can be published.
     * Comparison and practice can be empty when there is nothing meaningful to say yet.
     *
     * @return list<self>
     */
    public static function required(): array
    {
        return [
            self::Meaning,
            self::Purpose,
            self::Formation,
            self::Components,
            self::Particles,
            self::Usage,
            self::Mistakes,
        ];
    }
}
