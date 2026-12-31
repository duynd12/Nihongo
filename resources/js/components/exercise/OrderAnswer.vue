<script setup lang="ts">
import { RotateCcw } from '@lucide/vue';
import { computed, ref } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import type { ExerciseQuestion } from '@/types/content';

/**
 * Tap tokens to build the sentence; tap a placed token to put it back. Plain
 * buttons, so it works with a keyboard and screen readers (no drag needed).
 */
const props = defineProps<{
    question: ExerciseQuestion;
    given: string[] | null;
    locked: boolean;
}>();
const emit = defineEmits<{ answer: [order: string[]] }>();

const placed = ref<string[]>(props.given ?? []);
const byId = computed(() =>
    Object.fromEntries(props.question.tokens.map((t) => [t.id, t.text])),
);
const bank = computed(() =>
    props.question.tokens.filter((t) => !placed.value.includes(t.id)),
);
const complete = computed(
    () => placed.value.length === props.question.tokens.length,
);
</script>

<template>
    <div class="grid gap-3">
        <div
            class="flex min-h-14 flex-wrap items-center gap-2 rounded-xl border-2 border-dashed p-2"
            :class="complete ? 'border-primary bg-primary/5' : 'border-border'"
            aria-label="Câu bạn sắp xếp"
            role="group"
        >
            <span
                v-if="placed.length === 0"
                class="px-2 text-sm text-muted-foreground"
                >Bấm các mảnh bên dưới theo đúng thứ tự.</span
            >
            <button
                v-for="(id, index) in placed"
                :key="id"
                type="button"
                :disabled="locked"
                class="rounded-lg border bg-card px-3 py-1.5 text-lg shadow-sm enabled:hover:border-destructive"
                :aria-label="`Bỏ mảnh ${index + 1}`"
                @click="placed.splice(index, 1)"
            >
                <JaText :text="byId[id]" />
            </button>
        </div>

        <div
            v-if="!locked"
            class="flex flex-wrap gap-2"
            aria-label="Các mảnh"
            role="group"
        >
            <button
                v-for="token in bank"
                :key="token.id"
                type="button"
                class="rounded-lg border-2 border-primary/30 bg-primary/5 px-3 py-1.5 text-lg font-semibold hover:border-primary"
                @click="placed.push(token.id)"
            >
                <JaText :text="token.text" />
            </button>
        </div>

        <div v-if="!locked" class="flex gap-2">
            <button
                type="button"
                class="rounded-xl bg-primary px-5 py-2 font-semibold text-primary-foreground disabled:opacity-50"
                :disabled="!complete"
                @click="emit('answer', [...placed])"
            >
                Kiểm tra
            </button>
            <button
                v-if="placed.length > 0"
                type="button"
                class="inline-flex items-center gap-1 rounded-xl border px-3 py-2 text-sm font-semibold hover:border-primary"
                @click="placed = []"
            >
                <RotateCcw class="size-4" aria-hidden="true" /> Làm lại
            </button>
        </div>
    </div>
</template>
