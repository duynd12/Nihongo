<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import LevelSwitcher from '@/components/public/LevelSwitcher.vue';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import { index as grammarIndex } from '@/routes/grammar';
import { index as kanjiIndex } from '@/routes/kanji';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import type {
    LessonSummary,
    LevelLink,
    LevelSummary,
    Seo,
} from '@/types/content';

const props = defineProps<{
    level: LevelSummary;
    levels: LevelLink[];
    course: { title_vi: string; url: string };
    lessons: LessonSummary[];
    seo: Seo;
}>();

/** The first level is the default list, so its links carry no level. */
const options = computed(() =>
    props.level.slug === props.levels[0]?.slug
        ? undefined
        : { query: { level: props.level.slug } },
);
const lists = computed(() =>
    [
        {
            label: 'Mẫu ngữ pháp',
            count: props.level.grammar_points_count ?? 0,
            href: grammarIndex(options.value),
        },
        {
            label: 'Từ vựng',
            count: props.level.vocabulary_count ?? 0,
            href: vocabularyIndex(options.value),
        },
        {
            label: 'Kanji',
            count: props.level.kanji_count ?? 0,
            href: kanjiIndex(options.value),
        },
    ].filter((list) => list.count > 0),
);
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
        <div class="mt-6 flex flex-wrap items-center gap-x-8 gap-y-4">
            <LevelSwitcher :levels="levels" :current="level.slug" unit="bài" />
            <ul class="flex flex-wrap gap-x-7 gap-y-2">
                <li v-for="list in lists" :key="list.label">
                    <Link
                        :href="list.href"
                        class="press inline-flex min-h-11 items-center gap-2 rounded-lg hover:text-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    >
                        <b class="text-2xl text-primary">{{
                            list.count.toLocaleString('vi-VN')
                        }}</b>
                        <span
                            class="font-semibold underline decoration-primary/40 underline-offset-4"
                            >{{ list.label }}</span
                        >
                    </Link>
                </li>
            </ul>
        </div>
    </PageHeader>

    <h2 class="mt-10 text-2xl font-bold">Danh sách bài học</h2>
    <p v-if="lessons.length === 0" class="mt-3 text-muted-foreground">
        Các bài học đang được biên soạn.
    </p>
    <ol
        v-else
        class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
    >
        <li v-for="lesson in lessons" :key="lesson.slug">
            <Link
                :href="lesson.url"
                class="press group flex h-full flex-col rounded-2xl border border-t-4 border-t-primary bg-card p-6 shadow-sm hover:border-primary hover:bg-secondary/40 hover:shadow-lg"
            >
                <span class="flex items-center justify-between">
                    <span
                        class="flex size-16 shrink-0 flex-col items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-md"
                        aria-hidden="true"
                    >
                        <span class="text-xs font-bold uppercase">Bài</span>
                        <span class="text-3xl leading-none font-extrabold">{{
                            lesson.number
                        }}</span>
                    </span>
                    <ChevronRight
                        class="size-10 shrink-0 rounded-full bg-secondary p-2 text-primary transition group-hover:translate-x-1 group-hover:bg-primary group-hover:text-primary-foreground"
                        aria-hidden="true"
                    />
                </span>
                <span
                    class="mt-5 block text-xl font-bold group-hover:text-primary"
                    ><span class="sr-only">Bài {{ lesson.number }}: </span
                    >{{ lesson.title_vi }}</span
                >
                <JaText
                    v-if="lesson.title_ja"
                    :text="lesson.title_ja"
                    class="mt-2 mb-5 block text-2xl font-bold wrap-anywhere break-keep text-primary"
                />
                <span class="mt-auto flex flex-wrap gap-2 text-sm">
                    <span
                        class="rounded-full bg-secondary px-3 py-1 font-medium text-secondary-foreground"
                        ><b>{{ lesson.grammar_points_count ?? 0 }}</b> mẫu ngữ
                        pháp</span
                    >
                    <span
                        class="rounded-full bg-highlight-soft px-3 py-1 font-medium text-foreground"
                        ><b>{{ lesson.vocabulary_count ?? 0 }}</b> từ vựng</span
                    >
                </span>
            </Link>
        </li>
    </ol>
</template>
