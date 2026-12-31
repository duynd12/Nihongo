<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import type { GrammarSummary } from '@/types/content';

defineProps<{ items: GrammarSummary[] }>();
</script>

<template>
    <ul class="grid gap-3">
        <li v-for="item in items" :key="item.slug">
            <Link
                :href="item.url"
                class="group flex items-center gap-4 rounded-2xl border bg-card p-4 shadow-sm transition hover:border-primary hover:shadow-md md:p-5"
            >
                <span
                    class="w-1.5 self-stretch rounded-full bg-primary/25 group-hover:bg-primary"
                    aria-hidden="true"
                />
                <span class="min-w-0 flex-1">
                    <JaText
                        :text="item.structure_ja"
                        class="block text-xl font-bold text-foreground group-hover:text-primary"
                    />
                    <span class="mt-1 block font-semibold">{{
                        item.meaning_vi
                    }}</span>
                    <span
                        v-if="item.romaji"
                        class="block text-sm text-muted-foreground italic"
                        >{{ item.romaji }}</span
                    >
                </span>
                <ChevronRight
                    class="size-5 shrink-0 text-muted-foreground group-hover:text-primary"
                    aria-hidden="true"
                />
            </Link>
        </li>
    </ul>
</template>
