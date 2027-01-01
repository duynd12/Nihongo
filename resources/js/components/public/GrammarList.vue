<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import type { GrammarSummary } from '@/types/content';

defineProps<{ items: GrammarSummary[] }>();
</script>

<template>
    <ul class="grid gap-3 sm:grid-cols-2">
        <li v-for="item in items" :key="item.slug">
            <Link
                :href="item.url"
                class="flex h-full flex-col rounded-2xl border bg-card p-5 transition-colors hover:border-primary hover:bg-secondary/40 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                <JaText
                    :text="item.structure_ja"
                    class="text-xl leading-loose font-bold text-primary"
                />
                <JaText
                    :text="item.meaning_vi"
                    lang="vi"
                    class="mt-1 font-semibold"
                />
                <span
                    v-if="item.romaji"
                    class="mt-1 text-sm text-muted-foreground"
                    >{{ item.romaji }}</span
                >
            </Link>
        </li>
    </ul>
</template>
