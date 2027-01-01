<?php

use App\Domain\Speech\Kana;

it('treats spellings of the same sound as equal', function (string $a, string $b) {
    expect(Kana::sound($a))->toBe(Kana::sound($b));
})->with([
    'いう is said ゆう' => ['どういう', 'ドーユー'],
    'long e' => ['がくせい', 'ガクセエ'],
    'long o' => ['がっこう', 'ガッコオ'],
    'long mark' => ['コーヒー', 'コオヒイ'],
    'particles' => ['わたしは がっこうへ ほんを', 'ワタシワガッコオエホンオ'],
    'punctuation' => ['はい、そうです。', 'ハイソオデス'],
]);

it('keeps different words apart', function (string $a, string $b) {
    expect(Kana::sound($a))->not->toBe(Kana::sound($b));
})->with([
    'length' => ['おばさん', 'おばあさん'],
    'doubled consonant' => ['きて', 'きって'],
    'reading' => ['にん', 'じん'],
]);

it('counts morae', function (string $kana, int $count) {
    expect(Kana::morae($kana))->toBe($count);
})->with([['がっこう', 4], ['きょう', 2], ['コーヒー', 4], ['かいしゃいん', 5]]);
