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
                class="flex h-full items-center gap-3 rounded-2xl border bg-card p-3.5 transition-colors hover:border-primary"
            >
                <span
                    class="grid size-9 shrink-0 place-items-center rounded-lg bg-secondary text-primary"
                >
                    <PencilLine class="size-5" aria-hidden="true" />
                </span>
                <span class="min-w-0">
                    <span class="block font-semibold">{{ item.title_vi }}</span>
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
