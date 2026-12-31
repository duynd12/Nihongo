import { afterEach, describe, expect, it, vi } from 'vite-plus/test';
import { useExerciseRunner } from '../useExerciseRunner';
import type { ExerciseDetail } from '@/types/content';

function exercise(kind: 'practice' | 'quiz'): ExerciseDetail {
    const question = (id: number) => ({
        id,
        number: id,
        type: 'multiple_choice',
        type_label: 'Chọn đáp án đúng',
        mode: 'choice' as const,
        prompt_vi: 'Câu hỏi',
        content_ja: null,
        difficulty: 1,
        options: [
            { uid: 'a', label_ja: 'は', label_vi: null },
            { uid: 'b', label_ja: 'を', label_vi: null },
        ],
        tokens: [],
        grammar: null,
    });

    return {
        id: 1,
        slug: 'demo',
        title_vi: 'Demo',
        description_vi: null,
        kind,
        kind_label: '',
        is_public_for_guests: true,
        url: '/bai-tap/demo',
        level: { code: 'N5', url: '/jlpt/n5' },
        lesson: null,
        grammar: null,
        questions: [question(1), question(2)],
        updated_at: null,
    };
}

const result = (correct: boolean) => ({
    correct,
    explanation_vi: 'Vì…',
    answer: null,
});

function mockFetch(reply: (url: string, body: any) => unknown) {
    const calls: { url: string; body: any }[] = [];
    vi.stubGlobal(
        'fetch',
        vi.fn(async (url: string, init: RequestInit) => {
            const body = JSON.parse(
                typeof init.body === 'string' ? init.body : '{}',
            );
            calls.push({ url, body });

            return new Response(JSON.stringify(reply(url, body)), {
                status: 200,
                headers: { 'Content-Type': 'application/json' },
            });
        }),
    );

    return calls;
}

afterEach(() => vi.unstubAllGlobals());

describe('useExerciseRunner', () => {
    it('checks each practice answer right away for guests, without saving', async () => {
        const calls = mockFetch(() => ({ results: { 1: result(true) } }));
        const runner = useExerciseRunner(exercise('practice'), false);

        await runner.submit(1, { option: 'a' });

        expect(calls).toHaveLength(1);
        expect(calls[0].url).toContain('/bai-tap/demo/kiem-tra');
        expect(calls[0].body.answers).toEqual([
            { question_id: 1, response: { option: 'a' } },
        ]);
        expect(runner.states[1].result?.correct).toBe(true);
    });

    it('holds guest quiz answers until hand-in, then checks them together', async () => {
        const calls = mockFetch(() => ({
            results: { 1: result(true), 2: result(false) },
        }));
        const runner = useExerciseRunner(exercise('quiz'), false);

        await runner.submit(1, { option: 'a' });
        await runner.submit(2, { option: 'a' });
        expect(calls).toHaveLength(0);
        expect(runner.states[1].pending).toBe(true);
        expect(runner.allAnswered.value).toBe(true);

        await runner.finish();
        expect(calls).toHaveLength(1);
        expect(calls[0].body.answers).toHaveLength(2);
        expect(runner.score.value).toEqual({ score: 1, max: 2 });
    });

    it('saves signed-in answers in one attempt and only answers once', async () => {
        const calls = mockFetch((url) =>
            url.includes('luot-lam/7/tra-loi')
                ? { result: result(false) }
                : { attempt: { id: 7 } },
        );
        const runner = useExerciseRunner(exercise('practice'), true);

        await runner.submit(1, { option: 'b' });
        await runner.submit(1, { option: 'a' });
        await runner.submit(2, { option: 'a' });

        expect(calls.map((c) => c.url)).toEqual([
            expect.stringContaining('/bai-tap/demo/luot-lam'),
            expect.stringContaining('/luot-lam/7/tra-loi'),
            expect.stringContaining('/luot-lam/7/tra-loi'),
        ]);
        expect(runner.states[1].response).toEqual({ option: 'b' });
    });

    it('shows the server message when a request fails', async () => {
        vi.stubGlobal(
            'fetch',
            vi.fn(
                async () =>
                    new Response(JSON.stringify({ message: 'x' }), {
                        status: 429,
                    }),
            ),
        );
        const runner = useExerciseRunner(exercise('practice'), false);

        await runner.submit(1, { option: 'a' });

        expect(runner.error.value).toContain('thử lại');
        expect(runner.states[1].result).toBeNull();
    });
});
