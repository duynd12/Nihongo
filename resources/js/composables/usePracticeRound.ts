import { computed, ref } from 'vue';
import type { PracticeItem } from '@/types/srs';

/**
 * A self-check practice round. The words are public, so each item carries its answer and
 * the check happens here; nothing is saved.
 */
export function usePracticeRound(items: PracticeItem[]) {
    const index = ref(0);
    const chosen = ref<number | null>(null);
    // Typed answers (dictation) are judged by the page, not by an option number.
    const typedResult = ref<boolean | null>(null);
    const correct = ref(0);
    // Flashcards: the learner says whether they remembered.
    const flipped = ref(false);
    const remembered = ref(0);
    const toRetry = ref<PracticeItem[]>([]);

    const current = computed(() => items[index.value] ?? null);
    const finished = computed(() => index.value >= items.length);
    const answered = computed(
        () => chosen.value !== null || typedResult.value !== null,
    );
    const isCorrect = computed(
        () =>
            typedResult.value ??
            (answered.value && chosen.value === current.value?.answer),
    );

    function choose(option: number) {
        if (answered.value || !current.value) {
            return;
        }

        chosen.value = option;
        if (option === current.value.answer) {
            correct.value++;
        } else {
            toRetry.value.push(current.value);
        }
    }

    function answerTyped(right: boolean) {
        if (answered.value || !current.value) {
            return;
        }

        typedResult.value = right;
        if (right) {
            correct.value++;
        } else {
            toRetry.value.push(current.value);
        }
    }

    function flip() {
        flipped.value = true;
    }

    function selfGrade(knewIt: boolean) {
        if (!current.value || !flipped.value) {
            return;
        }

        if (knewIt) {
            remembered.value++;
        } else {
            toRetry.value.push(current.value);
        }
        next();
    }

    function next() {
        index.value++;
        chosen.value = null;
        typedResult.value = null;
        flipped.value = false;
    }

    return {
        index,
        current,
        chosen,
        answered,
        isCorrect,
        correct,
        flipped,
        remembered,
        toRetry,
        finished,
        total: items.length,
        choose,
        answerTyped,
        flip,
        selfGrade,
        next,
    };
}
