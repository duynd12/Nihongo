<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AudioButton from '@/components/japanese/AudioButton.vue';
import type { VocabularySummary } from '@/types/content';

defineProps<{ words: VocabularySummary[] }>();
</script>

<template>
    <ul class="grid gap-3 sm:grid-cols-2">
        <!-- The link covers the card (after:inset-0); the play button sits above it. -->
        <li
            v-for="word in words"
            :key="word.slug"
            class="group relative flex items-center gap-4 rounded-2xl border bg-card p-4 transition-colors focus-within:border-primary hover:border-primary hover:bg-secondary/40"
        >
            <span
                lang="ja"
                class="grid min-h-14 min-w-14 shrink-0 place-items-center rounded-xl bg-secondary px-2 font-ja text-xl font-bold text-secondary-foreground"
                >{{ word.kanji ?? word.hiragana ?? word.katakana }}</span
            >
            <span class="min-w-0 flex-1">
                <span
                    v-if="word.kanji"
                    lang="ja"
                    class="block font-ja text-muted-foreground"
                    >{{ word.hiragana ?? word.katakana }}</span
                >
                <Link
                    :href="word.url"
                    class="block font-bold group-hover:text-primary after:absolute after:inset-0 after:rounded-2xl focus-visible:outline-none focus-visible:after:ring-2 focus-visible:after:ring-ring"
                    >{{ word.meaning_vi }}</Link
                >
                <span class="block text-sm text-muted-foreground"
                    >{{ word.romaji }} ·
                    <span class="font-semibold">{{
                        word.word_type_label
                    }}</span></span
                >
            </span>
            <AudioButton
                v-if="word.audio"
                :src="word.audio.url"
                :label="`Nghe từ ${word.kanji ?? word.hiragana ?? word.katakana}`"
                class="z-10"
            />
        </li>
    </ul>
</template>
