<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { VocabularySummary } from '@/types/content';

defineProps<{ words: VocabularySummary[] }>();
</script>

<template>
    <ul class="grid gap-2 sm:grid-cols-2">
        <li v-for="word in words" :key="word.slug">
            <Link
                :href="word.url"
                class="flex h-full items-baseline gap-3 rounded-md border p-3 hover:border-primary"
            >
                <span lang="ja" class="font-ja text-lg">{{
                    word.kanji ?? word.hiragana ?? word.katakana
                }}</span>
                <span class="min-w-0 flex-1">
                    <span
                        v-if="word.kanji"
                        lang="ja"
                        class="block font-ja text-sm text-muted-foreground"
                        >{{ word.hiragana ?? word.katakana }}</span
                    >
                    <span class="block">{{ word.meaning_vi }}</span>
                    <span class="block text-xs text-muted-foreground"
                        >{{ word.romaji }} · {{ word.word_type_label }}</span
                    >
                </span>
            </Link>
        </li>
    </ul>
</template>
