<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { VocabularySummary } from '@/types/content';

defineProps<{ words: VocabularySummary[] }>();
</script>

<template>
    <ul class="grid gap-3 sm:grid-cols-2">
        <li v-for="word in words" :key="word.slug">
            <Link
                :href="word.url"
                class="group flex h-full items-center gap-4 rounded-2xl border bg-card p-4 shadow-sm transition hover:border-primary hover:shadow-md"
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
                        class="block font-ja text-sm text-muted-foreground"
                        >{{ word.hiragana ?? word.katakana }}</span
                    >
                    <span class="block font-bold group-hover:text-primary">{{
                        word.meaning_vi
                    }}</span>
                    <span class="block text-sm text-muted-foreground"
                        >{{ word.romaji }} ·
                        <span class="font-semibold">{{
                            word.word_type_label
                        }}</span></span
                    >
                </span>
            </Link>
        </li>
    </ul>
</template>
