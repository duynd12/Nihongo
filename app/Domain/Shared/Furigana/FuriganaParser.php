<?php

declare(strict_types=1);

namespace App\Domain\Shared\Furigana;

/**
 * Parses furigana markup: "{漢字|かんじ}" marks a base text and its reading. Anything that
 * is not a complete, well-formed group is kept as literal text, so a typo never loses
 * characters. Mirrors resources/js/lib/furigana.ts; both are tested against
 * tests/fixtures/furigana.json.
 */
final class FuriganaParser
{
    private const string GROUP = '/\{([^{}|\r\n]+)\|([^{}|\r\n]+)\}/u';

    /** @return list<array{text: string, reading: string|null}> */
    public function parse(string $markup): array
    {
        $segments = [];
        $offset = 0;

        preg_match_all(self::GROUP, $markup, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);

        foreach ($matches as $match) {
            [$whole, $start] = $match[0];

            if ($start > $offset) {
                $segments[] = ['text' => substr($markup, $offset, $start - $offset), 'reading' => null];
            }

            $segments[] = ['text' => $match[1][0], 'reading' => $match[2][0]];
            $offset = $start + strlen($whole);
        }

        if ($offset < strlen($markup)) {
            $segments[] = ['text' => substr($markup, $offset), 'reading' => null];
        }

        return $segments;
    }

    /** Base text only, e.g. for meta descriptions and search. */
    public function plainText(string $markup): string
    {
        return implode('', array_column($this->parse($markup), 'text'));
    }

    /** Full reading in kana: ruby readings replace their base text. */
    public function reading(string $markup): string
    {
        return implode('', array_map(
            fn (array $segment) => $segment['reading'] ?? $segment['text'],
            $this->parse($markup),
        ));
    }

    /** True when the markup has no stray braces or pipes outside complete groups. */
    public function isValid(string $markup): bool
    {
        foreach ($this->parse($markup) as $segment) {
            if ($segment['reading'] === null && strpbrk($segment['text'], '{}|') !== false) {
                return false;
            }
        }

        return true;
    }

    /** Escaped HTML with <ruby> elements; safe to output without further escaping. */
    public function toHtml(string $markup): string
    {
        return implode('', array_map(function (array $segment): string {
            $text = e($segment['text']);

            return $segment['reading'] === null
                ? $text
                : "<ruby>{$text}<rp>(</rp><rt>".e($segment['reading']).'</rt><rp>)</rp></ruby>';
        }, $this->parse($markup)));
    }
}
