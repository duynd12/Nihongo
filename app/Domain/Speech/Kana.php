<?php

declare(strict_types=1);

namespace App\Domain\Speech;

/** Compares readings by sound: "がくせい", "ガクセイ" and "ガクセエ" are the same. */
final class Kana
{
    private const array VOWEL_ROWS = [
        'ア' => 'アカサタナハマヤラワガザダバパァャヮ',
        'イ' => 'イキシチニヒミリギジヂビピィ',
        'ウ' => 'ウクスツヌフムユルグズヅブプゥュヴ',
        'エ' => 'エケセテネヘメレゲゼデベペェ',
        'オ' => 'オコソトノホモヨロヲゴゾドボポォョ',
    ];

    /**
     * Katakana with long vowels written out, particles は/へ/を as they sound, and
     * everything that is not kana removed.
     */
    public static function sound(string $text): string
    {
        $katakana = (string) preg_replace('/[^ァ-ヴー]/u', '', mb_convert_kana($text, 'KVC'));
        $katakana = strtr($katakana, ['ヂ' => 'ジ', 'ヅ' => 'ズ', 'ヲ' => 'オ', 'ハ' => 'ワ', 'ヘ' => 'エ']);

        $sound = '';
        $vowel = '';
        foreach (mb_str_split($katakana) as $char) {
            $char = match (true) {
                $char === 'ー' => $vowel,
                $char === 'イ' && $vowel === 'エ' => 'エ',
                $char === 'ウ' && $vowel === 'オ' => 'オ',
                default => $char,
            };
            $sound .= $char;
            $vowel = self::vowel($char);
        }

        // いう is said ゆう: どういう is "dō yū".
        return str_replace('オイウ', 'オユウ', $sound);
    }

    /** Number of morae: small ゃゅょ and small vowels belong to the kana before them. */
    public static function morae(string $kana): int
    {
        $katakana = (string) preg_replace('/[^ァ-ヴー]/u', '', mb_convert_kana($kana, 'KVC'));

        return mb_strlen((string) preg_replace('/[ァィゥェォャュョヮ]/u', '', $katakana));
    }

    private static function vowel(string $char): string
    {
        foreach (self::VOWEL_ROWS as $vowel => $row) {
            if ($char !== '' && mb_strpos($row, $char) !== false) {
                return $vowel;
            }
        }

        return '';
    }
}
