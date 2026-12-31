<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Grading;

use App\Domain\Shared\Furigana\FuriganaParser;
use Normalizer;

/**
 * Makes typed answers comparable without being picky about things that do not
 * change the answer: full/half width (NFKC), letter case, spaces and punctuation
 * (。、！？ and their ASCII forms). Kana, kanji and long vowel marks are kept, so
 * たべて ≠ たべで and the comparison stays strict about the Japanese itself.
 */
final class AnswerNormalizer
{
    public function __construct(private readonly FuriganaParser $furigana) {}

    public function normalize(string $text): string
    {
        $text = Normalizer::normalize($text, Normalizer::FORM_KC) ?: $text;
        $text = mb_strtolower($text);

        return (string) preg_replace('/[\p{P}\p{Z}\s]+/u', '', $text);
    }

    /**
     * Every normalized form an accepted answer may be typed in: an accepted
     * "{食|た}べて" also accepts "食べて" and "たべて".
     *
     * @param  list<string>  $accepted
     * @return list<string>
     */
    public function acceptedForms(array $accepted): array
    {
        $forms = [];
        foreach ($accepted as $answer) {
            $forms[] = $this->normalize($this->furigana->plainText($answer));
            $forms[] = $this->normalize($this->furigana->reading($answer));
        }

        return array_values(array_unique(array_filter($forms, fn (string $form) => $form !== '')));
    }
}
