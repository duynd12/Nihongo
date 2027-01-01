<script setup lang="ts">
import { Check, X } from '@lucide/vue';
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import type { ExerciseQuestion, GradeResult } from '@/types/content';

const props = defineProps<{
    question: ExerciseQuestion;
    chosen: string | null;
    result: GradeResult | null;
    locked: boolean;
}>();
const emit = defineEmits<{ answer: [uid: string] }>();

const reveal = computed(() =>
    props.result?.answer?.mode === 'choice' ? props.result.answer : null,
);
const why = (uid: string) =>
    reveal.value?.options.find((o) => o.uid === uid) ?? null;

function state(uid: string): 'correct' | 'wrong' | 'chosen' | 'idle' {
    if (reveal.value) {
        if (reveal.value.correct_option === uid) {
            return 'correct';
        }

        return uid === props.chosen ? 'wrong' : 'idle';
    }

    return uid === props.chosen ? 'chosen' : 'idle';
}
</script>

<template>
    <ul class="grid gap-2 sm:grid-cols-2" role="list">
        <li v-for="(option, index) in question.options" :key="option.uid">
            <button
                type="button"
                :disabled="locked"
                :aria-pressed="option.uid === chosen"
                class="flex w-full items-start gap-3 rounded-xl border-2 bg-card p-3 text-left transition enabled:hover:border-primary enabled:hover:bg-primary/5 disabled:cursor-default"
                :class="{
                    'border-success bg-success/10':
                        state(option.uid) === 'correct',
                    'border-destructive bg-destructive/10':
                        state(option.uid) === 'wrong',
                    'border-primary bg-primary/5':
                        state(option.uid) === 'chosen',
                }"
                @click="emit('answer', option.uid)"
            >
                <span
                    class="grid size-7 shrink-0 place-items-center rounded-lg bg-secondary text-sm font-bold text-secondary-foreground"
                    aria-hidden="true"
                >
                    <Check
                        v-if="state(option.uid) === 'correct'"
                        class="size-4 text-success"
                    />
                    <X
                        v-else-if="state(option.uid) === 'wrong'"
                        class="size-4 text-destructive"
                    />
                    <template v-else>{{ 'ABCDEFGH'[index] }}</template>
                </span>
                <span class="min-w-0 flex-1">
                    <JaText
                        v-if="option.label_ja"
                        :text="option.label_ja"
                        class="block text-lg font-semibold"
                    />
                    <span
                        v-if="option.label_vi"
                        class="block"
                        :class="
                            option.label_ja
                                ? 'text-sm text-muted-foreground'
                                : 'font-semibold'
                        "
                        >{{ option.label_vi }}</span
                    >
                    <span
                        v-if="
                            why(option.uid)?.why_vi &&
                            !why(option.uid)?.is_correct
                        "
                        class="mt-1 block text-sm"
                    >
                        <b class="text-destructive">Vì sao sai:</b>
                        <JaText
                            :text="why(option.uid)?.why_vi ?? ''"
                            lang="vi"
                        />
                    </span>
                </span>
                <span v-if="state(option.uid) === 'correct'" class="sr-only"
                    >(đáp án đúng)</span
                >
                <span v-if="state(option.uid) === 'wrong'" class="sr-only"
                    >(bạn chọn, sai)</span
                >
            </button>
        </li>
    </ul>
</template>
