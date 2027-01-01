<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import type { GrammarSummary } from '@/types/content';

/** One pattern per row: the pattern on the left, what it means on the right. */
defineProps<{ items: GrammarSummary[] }>();
</script>

<template>
    <ul class="divide-y overflow-hidden rounded-2xl border bg-card">
        <li v-for="item in items" :key="item.slug">
            <Link
                :href="item.url"
                class="group flex items-center gap-4 px-4 py-2.5 transition-colors hover:bg-secondary/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none focus-visible:ring-inset sm:px-5"
            >
                <span
                    class="grid min-w-0 flex-1 gap-x-6 gap-y-1 sm:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] sm:items-center"
                >
                    <JaText
                        :text="item.structure_ja"
                        class="text-lg leading-[1.9] font-semibold text-primary"
                    />
                    <span class="min-w-0">
                        <JaText
                            :text="item.meaning_vi"
                            lang="vi"
                            class="block text-base leading-normal font-medium"
                        />
                        <span
                            v-if="item.romaji"
                            class="mt-0.5 block text-sm text-muted-foreground"
                            >{{ item.romaji }}</span
                        >
                    </span>
                </span>
                <ChevronRight
                    class="size-4 shrink-0 text-muted-foreground"
                    aria-hidden="true"
                />
            </Link>
        </li>
    </ul>
</template>
