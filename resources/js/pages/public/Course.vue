<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SeoHead from '@/components/public/SeoHead.vue';
import type { LevelSummary, Seo } from '@/types/content';

defineProps<{
    course: {
        slug: string;
        title_vi: string;
        description_vi: string | null;
        url: string;
    };
    levels: LevelSummary[];
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <h1 class="text-3xl font-semibold tracking-tight">{{ course.title_vi }}</h1>
    <p
        v-if="course.description_vi"
        class="mt-3 max-w-2xl text-muted-foreground"
    >
        {{ course.description_vi }}
    </p>

    <ul class="mt-6 grid gap-4 sm:grid-cols-2">
        <li v-for="level in levels" :key="level.slug">
            <Link
                :href="level.url"
                class="block h-full rounded-lg border p-5 transition-colors hover:border-primary"
            >
                <span class="text-2xl font-semibold">{{ level.code }}</span>
                <span class="mt-1 block font-medium">{{ level.title_vi }}</span>
                <span class="mt-3 block text-xs text-muted-foreground"
                    >{{ level.lessons_count ?? 0 }} bài</span
                >
            </Link>
        </li>
    </ul>
</template>
