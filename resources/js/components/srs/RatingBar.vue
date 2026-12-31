<script setup lang="ts">
import type { RatingValue, ReviewCard } from '@/types/srs';

/** The four answers, each with the wait it would schedule. Keys 1–4 also work. */
defineProps<{ ratings: ReviewCard['ratings']; disabled: boolean }>();
const emit = defineEmits<{ rate: [RatingValue] }>();

const style: Record<RatingValue, string> = {
    again: 'border-destructive/40 text-destructive hover:bg-destructive hover:text-white',
    hard: 'border-highlight/40 text-highlight hover:bg-highlight hover:text-white',
    good: 'border-success/40 text-success hover:bg-success hover:text-white',
    easy: 'border-primary/40 text-primary hover:bg-primary hover:text-primary-foreground',
};
</script>

<template>
    <div
        role="group"
        aria-label="Bạn nhớ từ này đến đâu?"
        class="grid grid-cols-2 gap-2 sm:grid-cols-4"
    >
        <button
            v-for="(rating, index) in ratings"
            :key="rating.value"
            type="button"
            :disabled="disabled"
            :aria-keyshortcuts="String(index + 1)"
            class="flex flex-col items-center rounded-2xl border-2 bg-card px-3 py-3 font-bold transition focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none disabled:opacity-50"
            :class="style[rating.value]"
            @click="emit('rate', rating.value)"
        >
            <span class="text-lg">{{ rating.label }}</span>
            <span class="text-xs font-semibold opacity-80"
                >ôn lại sau {{ rating.interval }}</span
            >
        </button>
    </div>
</template>
