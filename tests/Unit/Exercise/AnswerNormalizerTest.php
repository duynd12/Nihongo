<?php

use App\Domain\Exercise\Grading\AnswerNormalizer;
use App\Domain\Shared\Furigana\FuriganaParser;

beforeEach(fn () => $this->normalizer = new AnswerNormalizer(new FuriganaParser));

it('ignores width, case, spaces and punctuation', function (string $typed, string $expected) {
    expect($this->normalizer->normalize($typed))->toBe($this->normalizer->normalize($expected));
})->with([
    'full-width latin' => ['ＴＥＮ', 'ten'],
    'half-width katakana' => ['ｶﾀｶﾅ', 'カタカナ'],
    'japanese punctuation' => ['たべて。', 'たべて'],
    'ideographic space' => ['わたし　は', 'わたしは'],
    'vietnamese case and punctuation' => ['Tôi là sinh viên!', 'tôi là sinh viên'],
]);

it('stays strict about the Japanese itself', function (string $a, string $b) {
    expect($this->normalizer->normalize($a))->not->toBe($this->normalizer->normalize($b));
})->with([
    'dakuten' => ['たべて', 'たべで'],
    'long vowel' => ['コーヒー', 'コヒー'],
    'hiragana vs katakana' => ['たべて', 'タベテ'],
    'vietnamese tones' => ['tôi', 'tối'],
]);

it('accepts both the kanji and the kana form of a furigana answer', function () {
    $forms = $this->normalizer->acceptedForms(['{食|た}べて']);

    expect($forms)->toContain('食べて', 'たべて')->toHaveCount(2);
});
