<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { AttemptSummary } from '@/types/progress';

/** Submitted exercise attempts with their score, newest first. */
defineProps<{ items: AttemptSummary[] }>();

function percent(a: AttemptSummary): number {
    return a.max_score === 0 ? 0 : Math.round((a.score * 100) / a.max_score);
}

function when(iso: string | null): string {
    return iso === null
        ? ''
        : new Date(iso).toLocaleDateString('vi-VN', {
              day: 'numeric',
              month: 'numeric',
          });
}
</script>

<template>
    <ul class="divide-y">
        <li v-for="(a, i) in items" :key="i">
            <Link
                :href="a.url"
                class="flex items-center justify-between gap-3 py-3 hover:text-primary"
            >
                <span class="min-w-0">
                    <span class="block truncate font-bold">{{
                        a.title_vi
                    }}</span>
                    <span class="block text-xs text-muted-foreground"
                        >{{ a.kind === 'quiz' ? 'Kiểm tra' : 'Luyện tập' }} ·
                        {{ when(a.submitted_at) }}</span
                    >
                </span>
                <b
                    class="shrink-0 rounded-lg px-2.5 py-1 text-sm"
                    :class="
                        percent(a) >= 80
                            ? 'bg-success/10 text-success'
                            : percent(a) >= 50
                              ? 'bg-highlight-soft/60 text-foreground'
                              : 'bg-destructive/10 text-destructive'
                    "
                    >{{ a.score }}/{{ a.max_score }}</b
                >
            </Link>
        </li>
    </ul>
</template>
