import { computed, ref } from 'vue';
import { HttpError, postJson } from '@/lib/http';
import type {
    RatingValue,
    ReviewCard,
    ReviewCounts,
    ReviewSession,
} from '@/types/srs';

/**
 * One review session: show the front, reveal the back, send the learner's rating. The
 * server schedules and picks the next card; this only keeps the screen in step.
 */
export function useReviewSession(
    initial: ReviewSession,
    gradeUrl: (cardId: number) => string,
    now: () => number = () => Date.now(),
) {
    const card = ref<ReviewCard | null>(initial.card);
    const counts = ref<ReviewCounts>(initial.counts);
    const revealed = ref(false);
    const busy = ref(false);
    const notice = ref<string | null>(null);
    const error = ref<string | null>(null);
    const reviewedToday = ref(0);
    let shownAt = now();

    function show(session: ReviewSession) {
        card.value = session.card;
        counts.value = session.counts;
        revealed.value = false;
        shownAt = now();
    }

    function reveal() {
        if (card.value) {
            revealed.value = true;
        }
    }

    async function rate(rating: RatingValue) {
        if (!card.value || !revealed.value || busy.value) {
            return;
        }

        busy.value = true;
        error.value = null;
        notice.value = null;

        try {
            const next = await postJson<ReviewSession>(
                gradeUrl(card.value.id),
                {
                    rating,
                    review_count: card.value.review_count,
                    duration_ms: Math.min(now() - shownAt, 3_600_000),
                },
            );
            reviewedToday.value++;
            show(next);
        } catch (e) {
            // 409: graded in another tab; the server sends the current next card along.
            if (
                e instanceof HttpError &&
                (e.status === 409 || e.status === 422) &&
                isSession(e.body)
            ) {
                notice.value = e.message;
                show(e.body);
            } else {
                error.value = (e as Error).message;
            }
        } finally {
            busy.value = false;
        }
    }

    function isSession(body: unknown): body is ReviewSession {
        return typeof body === 'object' && body !== null && 'counts' in body;
    }

    const done = computed(() => card.value === null);

    return {
        card,
        counts,
        revealed,
        busy,
        notice,
        error,
        reviewedToday,
        done,
        reveal,
        rate,
        show,
    };
}
