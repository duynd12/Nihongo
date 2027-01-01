import { describe, expect, it } from 'vite-plus/test';
import { wordFurigana } from '../wordFurigana';

const word = (kanji: string | null, hiragana: string | null) =>
    wordFurigana({ kanji, hiragana, katakana: null });

describe('wordFurigana', () => {
    it('puts the reading over the kanji only', () => {
        expect(word('飼います', 'かいます')).toBe('{飼|か}います');
        expect(word('お土産', 'おみやげ')).toBe('お{土産|みやげ}');
        expect(word('心配', 'しんぱい')).toBe('{心配|しんぱい}');
        expect(word('間に合います', 'まにあいます')).toBe(
            '{間に合|まにあ}います',
        );
    });

    it('leaves words without kanji alone', () => {
        expect(word(null, 'できます')).toBe('できます');
        expect(
            wordFurigana({ kanji: null, hiragana: null, katakana: 'ペット' }),
        ).toBe('ペット');
    });
});
