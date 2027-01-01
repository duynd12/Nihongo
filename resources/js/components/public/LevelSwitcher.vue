<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { LevelLink } from '@/types/content';

/** Segmented control between levels. Each segment carries its own level colour. */
defineProps<{
    levels: LevelLink[];
    current: string | null;
    /** What the counts are, e.g. "mẫu" or "chữ". */
    unit: string;
}>();
</script>

<template>
    <nav
        v-if="levels.length > 1"
        aria-label="Chọn trình độ"
        class="inline-flex max-w-full rounded-2xl border bg-card p-1 shadow-sm"
    >
        <Link
            v-for="item in levels"
            :key="item.slug"
            :href="item.url"
            :data-level="item.slug"
            :aria-current="item.slug === current ? 'page' : undefined"
            class="press flex min-h-11 items-center gap-2 rounded-xl px-4 font-bold text-primary hover:bg-secondary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none aria-[current=page]:bg-primary aria-[current=page]:text-primary-foreground sm:px-5"
        >
            <span class="text-lg">{{ item.code }}</span>
            <span class="text-sm font-medium whitespace-nowrap"
                >{{ item.count.toLocaleString('vi-VN') }} {{ unit }}</span
            >
        </Link>
    </nav>
</template>
