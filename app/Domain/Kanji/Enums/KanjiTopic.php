<?php

declare(strict_types=1);

namespace App\Domain\Kanji\Enums;

/** Groups on the kanji list, shown in the order of the cases. */
enum KanjiTopic: string
{
    case Numbers = 'numbers';
    case Time = 'time';
    case People = 'people';
    case Body = 'body';
    case Position = 'position';
    case Nature = 'nature';
    case Places = 'places';
    case Qualities = 'qualities';
    case Actions = 'actions';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Numbers => 'Số đếm và tiền',
            self::Time => 'Thời gian và thứ trong tuần',
            self::People => 'Con người và gia đình',
            self::Body => 'Cơ thể',
            self::Position => 'Vị trí và phương hướng',
            self::Nature => 'Thiên nhiên',
            self::Places => 'Trường học, nơi chốn, đi lại',
            self::Qualities => 'Tính chất',
            self::Actions => 'Hành động',
            self::Other => 'Khác',
        };
    }
}
