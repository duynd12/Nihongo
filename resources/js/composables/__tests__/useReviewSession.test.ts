import { afterEach, describe, expect, it, vi } from 'vite-plus/test';
import { useReviewSession } from '../useReviewSession';
import type { ReviewCard, ReviewSession } from '@/types/srs';

function card(id: number, reviewCount = 0): ReviewCard {
    return {
        id,
        direction: 'ja_vi',
        direction_label: 'Nhật → Việt',
        asks_for_japanese: false,
        state: 'new',
        state_label: 'Mới',
        review_count: reviewCount,
        word: {
            slug: `w${id}`,
            kanji: null,
            hiragana: 'ことば',
            katakana: null,
            romaji: 'kotoba',
            meaning_vi: 'từ',
            word_type: 'noun',
            word_type_label: 'Danh từ',
            url: `/tu-vung/w${id}`,
            audio: null,
            image: null,
            example: null,
        },
        ratings: [
            { value: 'again', label: 'Quên', interval: '1 phút' },
            { value: 'hard', label: 'Khó', interval: '6 phút' },
            { value: 'good', label: 'Được', interval: '10 phút' },
            { value: 'easy', label: 'Dễ', interval: '4 ngày' },
        ],
    };
}

const counts = { learning: 0, review: 0, new: 2, total: 2 };

function respond(status: number, body: unknown) {
    vi.stubGlobal(
        'fetch',
        vi.fn().mockResolvedValue({
            ok: status < 400,
            status,
            json: () => Promise.resolve(body),
        }),
    );
}

afterEach(() => vi.unstubAllGlobals());

describe('useReviewSession', () => {
    it('only grades after the answer is shown', async () => {
        respond(200, { card: null, counts });
        const session = useReviewSession(
            { card: card(1), counts },
            (id) => `/g/${id}`,
        );

        await session.rate('good');
        expect(fetch).not.toHaveBeenCalled();

        session.reveal();
        await session.rate('good');
        expect(fetch).toHaveBeenCalledOnce();
    });

    it('sends the rating with the shown review count and moves on', async () => {
        const next: ReviewSession = {
            card: card(2),
            counts: { ...counts, new: 1, total: 1 },
        };
        respond(200, next);
        let clock = 1000;
        const session = useReviewSession(
            { card: card(1, 3), counts },
            (id) => `/g/${id}`,
            () => clock,
        );

        session.reveal();
        clock = 4500;
        await session.rate('easy');

        const [url, init] = vi.mocked(fetch).mock.calls[0];
        expect(url).toBe('/g/1');
        const body = typeof init?.body === 'string' ? init.body : '';
        expect(JSON.parse(body)).toEqual({
            rating: 'easy',
            review_count: 3,
            duration_ms: 3500,
        });
        expect(session.card.value?.id).toBe(2);
        expect(session.revealed.value).toBe(false);
        expect(session.counts.value.new).toBe(1);
        expect(session.reviewedToday.value).toBe(1);
    });

    it('takes the current card from a conflict response instead of failing', async () => {
        respond(409, {
            message: 'Thẻ này vừa được chấm ở nơi khác.',
            card: card(5),
            counts,
        });
        const session = useReviewSession(
            { card: card(1), counts },
            (id) => `/g/${id}`,
        );

        session.reveal();
        await session.rate('good');

        expect(session.card.value?.id).toBe(5);
        expect(session.notice.value).toContain('nơi khác');
        expect(session.error.value).toBeNull();
    });

    it('keeps the card and shows an error when the request fails', async () => {
        respond(500, {});
        const session = useReviewSession(
            { card: card(1), counts },
            (id) => `/g/${id}`,
        );

        session.reveal();
        await session.rate('good');

        expect(session.card.value?.id).toBe(1);
        expect(session.revealed.value).toBe(true);
        expect(session.error.value).toBeTruthy();
    });
});
