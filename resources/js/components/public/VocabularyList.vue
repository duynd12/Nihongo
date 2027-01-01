<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import { wordFurigana } from '@/lib/wordFurigana';
import type { VocabularySummary } from '@/types/content';

/**
 * One word per row in fixed columns, so the eye runs straight down the words or the
 * meanings. The link covers the row (after:inset-0); the play button sits above it.
 */
defineProps<{ words: VocabularySummary[] }>();
</script>

<template>
    <ul class="divide-y overflow-hidden rounded-2xl border bg-card">
        <li
            v-for="word in words"
            :key="word.slug"
            class="group relative flex items-center gap-4 px-4 py-2 transition-colors hover:bg-secondary/50 sm:gap-6 sm:px-5"
        >
            <AudioButton
                v-if="word.audio"
                :src="word.audio.url"
                :label="`Nghe từ ${word.kanji ?? word.hiragana ?? word.katakana}`"
                class="z-10"
            />
            <div
                class="grid min-w-0 flex-1 gap-x-6 gap-y-1 sm:grid-cols-[12rem_minmax(0,1fr)] sm:items-center"
            >
                <JaText
                    :text="wordFurigana(word)"
                    class="text-xl leading-[1.9] font-semibold wrap-anywhere"
                />
                <div class="min-w-0">
                    <Link
                        :href="word.url"
                        class="block text-base leading-snug font-medium group-hover:text-primary after:absolute after:inset-0 focus-visible:outline-none focus-visible:after:ring-2 focus-visible:after:ring-ring focus-visible:after:ring-inset"
                        >{{ word.meaning_vi }}</Link
                    >
                    <p
                        class="mt-0.5 flex flex-wrap gap-x-4 text-sm text-muted-foreground"
                    >
                        <span>{{ word.romaji }}</span>
                        <span class="sm:ml-auto">{{
                            word.word_type_label
                        }}</span>
                    </p>
                </div>
            </div>
        </li>
    </ul>
</template>
