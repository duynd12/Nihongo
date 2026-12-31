<script setup lang="ts">
import { ref } from 'vue';

const props = defineProps<{
    questionId: number;
    japanese: boolean;
    given: string | null;
    locked: boolean;
}>();
const emit = defineEmits<{ answer: [text: string] }>();

const text = ref(props.given ?? '');

function submit(): void {
    if (text.value.trim() !== '') {
        emit('answer', text.value);
    }
}
</script>

<template>
    <form class="flex flex-wrap gap-2" @submit.prevent="submit">
        <label :for="`answer-${questionId}`" class="sr-only">Câu trả lời</label>
        <input
            :id="`answer-${questionId}`"
            v-model="text"
            :lang="japanese ? 'ja' : 'vi'"
            :disabled="locked"
            autocomplete="off"
            autocapitalize="off"
            spellcheck="false"
            maxlength="500"
            class="field-control min-w-0 flex-1 text-lg"
            :class="{ 'font-ja': japanese }"
            :placeholder="
                japanese
                    ? 'Gõ bằng tiếng Nhật (kana hoặc kanji)…'
                    : 'Gõ câu trả lời…'
            "
        />
        <button
            v-if="!locked"
            type="submit"
            class="rounded-xl bg-primary px-5 py-2 font-semibold text-primary-foreground disabled:opacity-50"
            :disabled="text.trim() === ''"
        >
            Kiểm tra
        </button>
    </form>
</template>
