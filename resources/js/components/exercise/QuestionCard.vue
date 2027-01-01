<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import ChoiceAnswer from '@/components/exercise/ChoiceAnswer.vue';
import OrderAnswer from '@/components/exercise/OrderAnswer.vue';
import ResultPanel from '@/components/exercise/ResultPanel.vue';
import TextAnswer from '@/components/exercise/TextAnswer.vue';
import JaText from '@/components/japanese/JaText.vue';
import type {
    ExerciseQuestion,
    ExerciseResponse,
    GradeResult,
} from '@/types/content';

const props = defineProps<{
    question: ExerciseQuestion;
    response: ExerciseResponse | null;
    result: GradeResult | null;
    pending: boolean;
    busy: boolean;
}>();
const emit = defineEmits<{ answer: [response: ExerciseResponse] }>();

const locked = computed(
    () => props.result !== null || props.pending || props.busy,
);
// Translation may go either way; every other typed answer is Japanese.
const japaneseAnswer = computed(
    () =>
        props.question.type !== 'translation' ||
        props.question.content_ja === null,
);
const chosen = computed(() =>
    props.response && 'option' in props.response ? props.response.option : null,
);
const typed = computed(() =>
    props.response && 'text' in props.response ? props.response.text : null,
);
const ordered = computed(() =>
    props.response && 'order' in props.response ? props.response.order : null,
);
</script>

<template>
    <article
        :id="`cau-${question.number}`"
        class="scroll-mt-20 rounded-2xl border bg-card p-5 shadow-sm"
        :class="{
            'border-success/50': result?.correct,
            'border-destructive/50': result && !result.correct,
        }"
    >
        <header class="flex flex-wrap items-center gap-2 text-sm">
            <span
                class="grid size-8 place-items-center rounded-xl bg-primary font-bold text-primary-foreground"
                >{{ question.number }}</span
            >
            <span
                class="rounded-full bg-secondary px-2.5 py-0.5 font-semibold text-secondary-foreground"
                >{{ question.type_label }}</span
            >
            <span
                class="text-muted-foreground"
                :title="`Độ khó ${question.difficulty}/5`"
            >
                <span aria-hidden="true"
                    >{{ '●'.repeat(question.difficulty)
                    }}{{ '○'.repeat(5 - question.difficulty) }}</span
                >
                <span class="sr-only"
                    >Độ khó {{ question.difficulty }} trên 5</span
                >
            </span>
        </header>

        <h2 class="mt-3 text-lg font-bold">
            <JaText :text="question.prompt_vi" lang="vi" />
        </h2>
        <JaText
            v-if="question.content_ja"
            :text="question.content_ja"
            as="p"
            class="mt-2 rounded-xl bg-secondary/40 px-4 py-3 text-2xl leading-loose"
        />

        <div class="mt-4">
            <ChoiceAnswer
                v-if="question.mode === 'choice'"
                :question="question"
                :chosen="chosen"
                :result="result"
                :locked="locked"
                @answer="(uid) => emit('answer', { option: uid })"
            />
            <TextAnswer
                v-else-if="question.mode === 'text'"
                :question-id="question.id"
                :japanese="japaneseAnswer"
                :given="typed"
                :locked="locked"
                @answer="(text) => emit('answer', { text })"
            />
            <OrderAnswer
                v-else
                :question="question"
                :given="ordered"
                :locked="locked"
                @answer="(order) => emit('answer', { order })"
            />
        </div>

        <p v-if="pending" class="mt-4 text-sm font-semibold text-primary">
            Đã ghi nhận. Kết quả hiện khi bạn nộp bài.
        </p>
        <ResultPanel
            v-if="result"
            :result="result"
            :japanese="japaneseAnswer"
            class="mt-4"
        />
        <p
            v-if="result && !result.correct && question.grammar"
            class="mt-3 text-sm"
        >
            Ôn lại:
            <Link
                :href="question.grammar.url"
                class="font-bold text-primary hover:underline"
            >
                <JaText :text="question.grammar.structure_ja" />
            </Link>
        </p>
    </article>
</template>
