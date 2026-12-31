<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { PencilLine } from '@lucide/vue';
import type { ExerciseLink } from '@/types/content';

defineProps<{ items: ExerciseLink[] }>();
</script>

<template>
    <ul class="grid gap-3 sm:grid-cols-2">
        <li v-for="item in items" :key="item.slug">
            <Link
                :href="item.url"
                class="flex h-full items-center gap-3 rounded-2xl border bg-card p-4 shadow-sm transition hover:border-primary hover:shadow"
            >
                <span
                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-highlight-soft text-highlight"
                >
                    <PencilLine class="size-5" aria-hidden="true" />
                </span>
                <span class="min-w-0">
                    <span class="block font-bold">{{ item.title_vi }}</span>
                    <span class="text-sm text-muted-foreground"
                        >{{ item.kind_label }} ·
                        <b class="text-foreground">{{
                            item.questions_count
                        }}</b>
                        câu</span
                    >
                </span>
            </Link>
        </li>
    </ul>
</template>
