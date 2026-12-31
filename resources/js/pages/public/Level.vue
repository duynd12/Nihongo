<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import type { LessonSummary, LevelSummary, Seo } from '@/types/content';

defineProps<{
    level: LevelSummary;
    course: { title_vi: string; url: string };
    lessons: LessonSummary[];
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <p class="text-sm text-muted-foreground">
        <Link :href="course.url" class="hover:underline">{{
            course.title_vi
        }}</Link>
    </p>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">
        {{ level.code }} · {{ level.title_vi }}
    </h1>
    <p v-if="level.description_vi" class="mt-3 max-w-2xl text-muted-foreground">
        {{ level.description_vi }}
    </p>

    <h2 class="mt-8 text-xl font-semibold">Danh sách bài học</h2>
    <p v-if="lessons.length === 0" class="mt-3 text-sm text-muted-foreground">
        Các bài học đang được biên soạn.
    </p>
    <ol v-else class="mt-4 divide-y rounded-lg border">
        <li v-for="lesson in lessons" :key="lesson.slug">
            <Link
                :href="lesson.url"
                class="flex items-start gap-4 p-4 hover:bg-accent"
            >
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-md bg-muted font-semibold"
                    aria-hidden="true"
                    >{{ lesson.number }}</span
                >
                <span class="min-w-0">
                    <span class="block font-medium"
                        >Bài {{ lesson.number }}: {{ lesson.title_vi }}</span
                    >
                    <JaText
                        v-if="lesson.title_ja"
                        :text="lesson.title_ja"
                        class="block text-sm text-muted-foreground"
                    />
                    <span class="mt-1 block text-xs text-muted-foreground">
                        {{ lesson.grammar_points_count ?? 0 }} mẫu ngữ pháp ·
                        {{ lesson.vocabulary_count ?? 0 }} từ vựng
                    </span>
                </span>
            </Link>
        </li>
    </ol>
</template>
