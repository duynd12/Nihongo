<?php

declare(strict_types=1);

namespace App\Domain\Vocabulary\Enums;

enum WordType: string
{
    case Noun = 'noun';
    case Pronoun = 'pronoun';
    case Verb = 'verb';
    case IAdjective = 'i_adjective';
    case NaAdjective = 'na_adjective';
    case Adverb = 'adverb';
    case Particle = 'particle';
    case Counter = 'counter';
    case Suffix = 'suffix';
    case Prefix = 'prefix';
    case Conjunction = 'conjunction';
    case Interjection = 'interjection';
    case Expression = 'expression';

    public function label(): string
    {
        return match ($this) {
            self::Noun => 'Danh từ',
            self::Pronoun => 'Đại từ',
            self::Verb => 'Động từ',
            self::IAdjective => 'Tính từ đuôi い',
            self::NaAdjective => 'Tính từ đuôi な',
            self::Adverb => 'Phó từ',
            self::Particle => 'Trợ từ',
            self::Counter => 'Lượng từ',
            self::Suffix => 'Hậu tố',
            self::Prefix => 'Tiền tố',
            self::Conjunction => 'Liên từ',
            self::Interjection => 'Thán từ',
            self::Expression => 'Cụm từ / Câu nói',
        };
    }
}
