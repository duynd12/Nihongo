import { computed, reactive, ref } from 'vue';
import { HttpError, postJson } from '@/lib/http';
import {
    answer as answerRoute,
    finish as finishRoute,
} from '@/routes/attempts';
import { check as checkRoute } from '@/routes/exercises';
import { start as startRoute } from '@/routes/exercises/attempts';
import type {
    ExerciseDetail,
    ExerciseResponse,
    GradeResult,
} from '@/types/content';

type QuestionState = {
    response: ExerciseResponse | null;
    result: GradeResult | null;
    /** Quiz answers are kept until the learner hands in the whole quiz. */
    pending: boolean;
    startedAt: number;
};

/**
 * Runs one exercise. Every answer is checked by the server; the browser only
 * ever learns the correct answer from the server's reply.
 *
 * - Signed-in learners: answers are saved in an attempt (first answer counts).
 * - Guests: answers are checked without saving anything.
 * - Practice: feedback after each answer. Quiz: feedback after handing in.
 */
export function useExerciseRunner(
    exercise: ExerciseDetail,
    savesProgress: boolean,
) {
    const isQuiz = exercise.kind === 'quiz';
    const states = reactive<Record<number, QuestionState>>({});
    const attemptId = ref<number | null>(null);
    const busy = ref(false);
    const error = ref<string | null>(null);
    const finished = ref(false);
    const score = ref<{ score: number; max: number } | null>(null);

    function reset(): void {
        for (const q of exercise.questions) {
            states[q.id] = {
                response: null,
                result: null,
                pending: false,
                startedAt: Date.now(),
            };
        }
        attemptId.value = null;
        finished.value = false;
        score.value = null;
        error.value = null;
    }
    reset();

    const answeredCount = computed(
        () =>
            exercise.questions.filter(
                (q) => states[q.id].result || states[q.id].pending,
            ).length,
    );
    const allAnswered = computed(
        () => answeredCount.value === exercise.questions.length,
    );

    async function ensureAttempt(): Promise<number> {
        if (attemptId.value === null) {
            const json = await postJson<{ attempt: { id: number } }>(
                startRoute(exercise.slug).url,
            );
            attemptId.value = json.attempt.id;
        }

        return attemptId.value;
    }

    async function run(task: () => Promise<void>): Promise<void> {
        busy.value = true;
        error.value = null;
        try {
            await task();
        } catch (e) {
            error.value =
                e instanceof HttpError || e instanceof Error
                    ? e.message
                    : 'Có lỗi xảy ra.';
        } finally {
            busy.value = false;
        }
    }

    function submit(questionId: number, response: ExerciseResponse) {
        const state = states[questionId];
        if (state.result || state.pending || busy.value) {
            return Promise.resolve();
        }

        return run(async () => {
            const duration = Date.now() - state.startedAt;

            if (savesProgress) {
                const id = await ensureAttempt();
                const json = await postJson<{
                    result: GradeResult | { saved: true };
                }>(answerRoute(id).url, {
                    question_id: questionId,
                    response,
                    duration_ms: duration,
                });
                state.response = response;
                if ('correct' in json.result) {
                    state.result = json.result;
                } else {
                    state.pending = true;
                }

                return;
            }

            state.response = response;
            if (isQuiz) {
                state.pending = true;

                return;
            }
            const json = await postJson<{
                results: Record<number, GradeResult>;
            }>(checkRoute(exercise.slug).url, {
                answers: [{ question_id: questionId, response }],
            });
            state.result = json.results[questionId];
        });
    }

    /** Hand in: scores the attempt (saved) or checks all quiz answers (guests). */
    function finish() {
        return run(async () => {
            if (savesProgress && attemptId.value !== null) {
                const json = await postJson<{
                    score: number;
                    max_score: number;
                    results: Record<number, GradeResult>;
                }>(finishRoute(attemptId.value).url);
                for (const [id, result] of Object.entries(json.results)) {
                    states[Number(id)].result = result;
                    states[Number(id)].pending = false;
                }
                score.value = { score: json.score, max: json.max_score };
            } else {
                const pending = exercise.questions.filter(
                    (q) => states[q.id].pending && states[q.id].response,
                );
                if (pending.length > 0) {
                    const json = await postJson<{
                        results: Record<number, GradeResult>;
                    }>(checkRoute(exercise.slug).url, {
                        answers: pending.map((q) => ({
                            question_id: q.id,
                            response: states[q.id].response,
                        })),
                    });
                    for (const q of pending) {
                        states[q.id].result = json.results[q.id];
                        states[q.id].pending = false;
                    }
                }
                score.value = {
                    score: exercise.questions.filter(
                        (q) => states[q.id].result?.correct,
                    ).length,
                    max: exercise.questions.length,
                };
            }
            finished.value = true;
        });
    }

    return {
        states,
        busy,
        error,
        finished,
        score,
        isQuiz,
        answeredCount,
        allAnswered,
        submit,
        finish,
        reset,
    };
}
