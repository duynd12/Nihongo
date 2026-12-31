<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Enums;

/** The word form a grammar pattern attaches to. */
enum FormationInput: string
{
    case Noun = 'noun';
    case IAdjective = 'i_adjective';
    case NaAdjective = 'na_adjective';
    case VerbMasuStem = 'verb_masu_stem';
    case VerbMasu = 'verb_masu';
    case VerbDictionary = 'verb_dictionary';
    case VerbTe = 'verb_te';
    case VerbTa = 'verb_ta';
    case VerbNai = 'verb_nai';
    case Sentence = 'sentence';

    public function label(): string
    {
        return match ($this) {
            self::Noun => 'Danh từ (N)',
            self::IAdjective => 'Tính từ đuôi い',
            self::NaAdjective => 'Tính từ đuôi な',
            self::VerbMasuStem => 'Động từ bỏ ます (Vます)',
            self::VerbMasu => 'Động từ thể ます',
            self::VerbDictionary => 'Động từ thể từ điển (Vる)',
            self::VerbTe => 'Động từ thể て (Vて)',
            self::VerbTa => 'Động từ thể た (Vた)',
            self::VerbNai => 'Động từ thể ない (Vない)',
            self::Sentence => 'Câu',
        };
    }
}
