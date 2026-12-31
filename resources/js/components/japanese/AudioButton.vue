<script setup lang="ts">
import { Volume2 } from '@lucide/vue';
import { onBeforeUnmount, ref } from 'vue';

/**
 * A small play button. The audio element is created on first click only, so
 * pages with many examples download nothing until the learner asks to listen.
 */
const props = defineProps<{ src: string; label: string }>();

const playing = ref(false);
let audio: HTMLAudioElement | null = null;

function play(): void {
    audio ??= new Audio(props.src);
    audio.onended = () => (playing.value = false);
    audio.currentTime = 0;
    playing.value = true;
    audio.play().catch(() => (playing.value = false));
}

onBeforeUnmount(() => audio?.pause());
</script>

<template>
    <button
        type="button"
        :aria-label="label"
        :title="label"
        class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary transition hover:bg-primary hover:text-primary-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        :class="{ 'bg-primary text-primary-foreground': playing }"
        @click="play"
    >
        <Volume2 class="size-4" aria-hidden="true" />
    </button>
</template>
