<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import type { GrammarProgress } from '@/types/progress';

/** Grammar points with their exercise accuracy; weak ones are marked in vermilion. */
defineProps<{ items: GrammarProgress[] }>();
</script>

<template>
    <ul class="divide-y">
        <li v-for="g in items" :key="g.url">
            <Link
                :href="g.url"
                class="flex items-center justify-between gap-3 py-3 hover:text-primary"
            >
                <span class="min-w-0">
                    <JaText
                        :text="g.structure_ja"
                        class="block text-lg font-bold"
                    />
                    <span
                        class="block text-sm font-semibold text-muted-foreground"
                        >{{ g.meaning_vi }}</span
                    >
                </span>
                <span class="shrink-0 text-right text-sm">
                    <b
                        v-if="g.accuracy !== null"
                        class="block text-lg"
                        :class="g.weak ? 'text-destructive' : 'text-success'"
                        >{{ g.accuracy }}%</b
                    >
                    <span class="block text-xs text-muted-foreground">
                        <template v-if="g.accuracy !== null"
                            >{{ g.correct }} đúng · {{ g.wrong }} sai</template
                        >
                        <template v-else>Đã xem {{ g.views }} lần</template>
                    </span>
                </span>
            </Link>
        </li>
    </ul>
</template>
