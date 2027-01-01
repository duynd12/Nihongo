<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { ChevronRight } from "@lucide/vue";
import JaText from "@/components/japanese/JaText.vue";
import PageHeader from "@/components/public/PageHeader.vue";
import SeoHead from "@/components/public/SeoHead.vue";
import type { LessonSummary, LevelSummary, Seo } from "@/types/content";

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
                class="group flex items-center gap-4 rounded-2xl border border-l-4 border-l-primary bg-card p-4 shadow-sm transition hover:border-primary hover:bg-secondary/40 hover:shadow-lg md:gap-6 md:p-6"
            >
                <span
                    class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl shadow-md md:size-20 bg-primary text-primary-foreground"
                    aria-hidden="true"
                >
                    <span class="text-xs font-bold uppercase">Bài</span>
                    <span
                        class="text-3xl leading-none font-extrabold md:text-4xl"
                        >{{ lesson.number }}</span
                    >
                </span>
                <span class="min-w-0 flex-1">
                    <span
                        class="block text-xl font-bold group-hover:text-primary md:text-2xl"
                        ><span class="sr-only">Bài {{ lesson.number }}: </span
                        >{{ lesson.title_vi }}</span
                    >
                    <JaText
                        v-if="lesson.title_ja"
                        :text="lesson.title_ja"
                        class="mt-1 block text-2xl font-bold text-primary md:text-3xl"
                    />
                    <span class="mt-3 flex flex-wrap gap-2 text-sm">
                        <span
                            class="rounded-full bg-secondary px-3 py-1 font-medium text-secondary-foreground"
                            ><b>{{ lesson.grammar_points_count ?? 0 }}</b> mẫu
                            ngữ pháp</span
                        >
                        <span
                            class="rounded-full bg-highlight-soft px-3 py-1 font-medium text-foreground"
                            ><b>{{ lesson.vocabulary_count ?? 0 }}</b> từ
                            vựng</span
                        >
                    </span>
                </span>
                <ChevronRight
                    class="size-10 shrink-0 rounded-full bg-secondary p-2 text-primary transition group-hover:translate-x-1 group-hover:bg-primary group-hover:text-primary-foreground"
                    aria-hidden="true"
                />
            </Link>
        </li>
    </ol>
</template>
