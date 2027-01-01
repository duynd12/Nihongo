import { describe, expect, it } from 'vite-plus/test';
import { usePracticeRound } from '../usePracticeRound';
import type { PracticeItem } from '@/types/srs';

function item(key: string, answer: number | null): PracticeItem {
    return {
        key,
        word: {
            slug: key,
            kanji: null,
            hiragana: 'ことば',
            katakana: null,
            romaji: 'kotoba',
            meaning_vi: key,
            word_type: 'noun',
            word_type_label: 'Danh từ',
            pitch_accent: null,
            url: `/tu-vung/${key}`,
            audio: null,
        },
        sentence: null,
        prompt: { kind: 'word', kanji: null, kana: 'ことば' },
        options:
            answer === null ? [] : [{ meaning_vi: 'a' }, { meaning_vi: 'b' }],
        answer,
    };
}

describe('usePracticeRound', () => {
    it('scores choices, keeps the first answer and lists mistakes', () => {
        const round = usePracticeRound([item('a', 0), item('b', 1)]);

        round.choose(0);
        round.choose(1); // ignored: already answered
        expect(round.isCorrect.value).toBe(true);

        round.next();
        round.choose(0);
        expect(round.isCorrect.value).toBe(false);

        round.next();
        expect(round.finished.value).toBe(true);
        expect(round.correct.value).toBe(1);
        expect(round.toRetry.value.map((i) => i.key)).toEqual(['b']);
    });

    it('lets flashcards be graded only after flipping', () => {
        const round = usePracticeRound([item('a', null), item('b', null)]);

        round.selfGrade(true); // not flipped yet
        expect(round.index.value).toBe(0);

        round.flip();
        round.selfGrade(true);
        round.flip();
        round.selfGrade(false);

        expect(round.finished.value).toBe(true);
        expect(round.remembered.value).toBe(1);
        expect(round.toRetry.value.map((i) => i.key)).toEqual(['b']);
    });
});

describe('typed answers', () => {
    it('counts the first judgement and resets for the next item', () => {
        const round = usePracticeRound([item('a', null), item('b', null)]);

        round.answerTyped(false);
        round.answerTyped(true); // ignored: already answered
        expect(round.answered.value).toBe(true);
        expect(round.isCorrect.value).toBe(false);

        round.next();
        expect(round.answered.value).toBe(false);
        round.answerTyped(true);
        expect(round.isCorrect.value).toBe(true);
        expect(round.correct.value).toBe(1);
        expect(round.toRetry.value.map((i) => i.key)).toEqual(['a']);
    });
});
