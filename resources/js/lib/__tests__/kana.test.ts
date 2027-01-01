import { describe, expect, it } from 'vitest';
import { isSameWord, morae, pitchPattern } from '../kana';

const school = { kanji: '学校', kana: 'がっこう', romaji: 'gakkō' };

describe('isSameWord', () => {
    it.each(['がっこう', 'ガッコウ', '学校', 'gakkou', 'Gakkō', ' がっこう。'])(
        'accepts %s',
        (typed) => expect(isSameWord(typed, school)).toBe(true),
    );

    // Length and doubled consonants change the word, so they must be right.
    it.each(['', 'がこう', 'がっこ', 'gakko', 'gakou'])(
        'rejects "%s"',
        (typed) => expect(isSameWord(typed, school)).toBe(false),
    );

    it('ignores the placeholder of suffixes', () => {
        expect(
            isSameWord('にん', {
                kanji: '～人',
                kana: '～にん',
                romaji: '~nin',
            }),
        ).toBe(true);
    });
});

describe('morae', () => {
    it('keeps small kana with the kana before them', () => {
        expect(morae('きょう')).toEqual(['きょ', 'う']);
        expect(morae('～がっこう')).toEqual(['が', 'っ', 'こ', 'う']);
        expect(morae('コーヒー')).toEqual(['コ', 'ー', 'ヒ', 'ー']);
    });
});

describe('pitchPattern', () => {
    it.each([
        [4, 0, [false, true, true, true]],
        [3, 1, [true, false, false]],
        [3, 2, [false, true, false]],
        [3, 3, [false, true, true]],
        [1, 1, [true]],
    ])('%i morae, accent %i', (count, accent, high) =>
        expect(pitchPattern(count, accent)).toEqual(high),
    );
});
