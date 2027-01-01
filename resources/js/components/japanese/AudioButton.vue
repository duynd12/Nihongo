<script lang="ts">
// One sound at a time on the whole page: starting one stops the other.
let active: HTMLAudioElement | null = null;
</script>

<script setup lang="ts">
import { Turtle, Volume2 } from '@lucide/vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';

/**
 * A small play button. The audio element is created on first click only, so
 * pages with many examples download nothing until the learner asks to listen.
 */
const props = defineProps<{
    src: string;
    label: string;
    /** Play slower, at the same pitch. */
    slow?: boolean;
    /** Play once when shown (listening questions). Browsers may refuse the very first time. */
    autoplay?: boolean;
}>();

const playing = ref(false);
let audio: HTMLAudioElement | null = null;

function play(): void {
    if (audio === null) {
        audio = new Audio(props.src);
        audio.onended = audio.onpause = () => (playing.value = false);
    }
    if (active !== audio) {
        active?.pause();
        active = audio;
    }
    audio.playbackRate = props.slow ? 0.65 : 1;
    audio.currentTime = 0;
    playing.value = true;
    audio.play().catch(() => (playing.value = false));
}

onMounted(() => {
    if (props.autoplay) {
        play();
    }
});
onBeforeUnmount(() => audio?.pause());
</script>

<template>
    <button
        type="button"
        :aria-label="label"
        :title="label"
        class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary transition-colors hover:bg-primary hover:text-primary-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
        :class="{ 'bg-primary text-primary-foreground': playing }"
        @click="play"
    >
        <component
            :is="slow ? Turtle : Volume2"
            class="size-[45%]"
            aria-hidden="true"
        />
    </button>
</template>
