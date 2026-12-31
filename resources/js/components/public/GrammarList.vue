<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import type { GrammarSummary } from '@/types/content';

defineProps<{ items: GrammarSummary[] }>();
</script>

<template>
    <ul class="divide-y rounded-lg border">
        <li v-for="item in items" :key="item.slug">
            <Link :href="item.url" class="block p-4 hover:bg-accent">
                <JaText :text="item.structure_ja" class="text-lg font-medium" />
                <span class="mt-1 block">{{ item.meaning_vi }}</span>
                <span
                    v-if="item.romaji"
                    class="block text-xs text-muted-foreground italic"
                    >{{ item.romaji }}</span
                >
            </Link>
        </li>
    </ul>
</template>
