<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import PageHeader from '@/components/public/PageHeader.vue';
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

    <PageHeader
        :title="`${level.code} · ${level.title_vi}`"
        :description="level.description_vi"
    >
        <template #eyebrow>
            <Link :href="course.url" class="hover:underline">{{
                course.title_vi
            }}</Link>
        </template>
    </PageHeader>

    <h2 class="mt-10 text-2xl font-bold">Danh sách bài học</h2>
    <p v-if="lessons.length === 0" class="mt-3 text-muted-foreground">
        Các bài học đang được biên soạn.
    </p>
    <ol v-else class="mt-5 grid gap-3">
        <li v-for="lesson in lessons" :key="lesson.slug">
            <Link
                :href="lesson.url"
                class="group flex items-center gap-5 rounded-2xl border bg-card p-4 shadow-sm transition hover:border-primary hover:shadow-md md:p-5"
            >
                <span
                    class="grid size-14 shrink-0 place-items-center rounded-2xl bg-primary text-primary-foreground"
                    aria-hidden="true"
                >
                    <span class="text-[10px] font-semibold uppercase opacity-80"
                        >Bài</span
                    >
                    <span class="-mt-1.5 text-xl font-extrabold">{{
                        lesson.number
                    }}</span>
                </span>
                <span class="min-w-0 flex-1">
                    <span
                        class="block text-lg font-bold group-hover:text-primary"
                        >Bài {{ lesson.number }}: {{ lesson.title_vi }}</span
                    >
                    <JaText
                        v-if="lesson.title_ja"
                        :text="lesson.title_ja"
                        class="block text-secondary-foreground"
                    />
                    <span class="mt-2 flex flex-wrap gap-2 text-xs">
                        <span
                            class="rounded-full bg-secondary px-2.5 py-1 text-secondary-foreground"
                            ><b>{{ lesson.grammar_points_count ?? 0 }}</b> mẫu
                            ngữ pháp</span
                        >
                        <span
                            class="rounded-full bg-secondary px-2.5 py-1 text-secondary-foreground"
                            ><b>{{ lesson.vocabulary_count ?? 0 }}</b> từ
                            vựng</span
                        >
                    </span>
                </span>
                <ChevronRight
                    class="size-5 shrink-0 text-muted-foreground group-hover:text-primary"
                    aria-hidden="true"
                />
            </Link>
        </li>
    </ol>
</template>
