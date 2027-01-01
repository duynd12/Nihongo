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
        <div class="mt-4 flex flex-wrap items-center gap-x-8 gap-y-4">
            <LevelSwitcher :levels="levels" :current="level.slug" unit="bài" />
            <ul class="flex flex-wrap gap-x-7 gap-y-2">
                <li v-for="list in lists" :key="list.label">
                    <Link
                        :href="list.href"
                        class="press inline-flex min-h-11 items-center gap-2 rounded-lg hover:text-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    >
                        <b class="text-xl text-primary">{{
                            list.count.toLocaleString('vi-VN')
                        }}</b>
                        <span
                            class="font-medium underline decoration-primary/40 underline-offset-4"
                            >{{ list.label }}</span
                        >
                    </Link>
                </li>
            </ul>
        </div>
    </PageHeader>

    <h2 class="mt-8 text-xl font-bold">Danh sách bài học</h2>
    <p v-if="lessons.length === 0" class="mt-3 text-muted-foreground">
        Các bài học đang được biên soạn.
    </p>
    <ol
        v-else
        class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
    >
        <li v-for="lesson in lessons" :key="lesson.slug">
            <Link
                :href="lesson.url"
                class="press group flex h-full flex-col rounded-xl border bg-card p-5 hover:border-primary"
            >
                <span
                    class="flex items-center justify-between text-sm font-semibold text-primary"
                    aria-hidden="true"
                >
                    <span class="rounded-md bg-secondary px-2 py-0.5"
                        >Bài {{ lesson.number }}</span
                    >
                    <ChevronRight
                        class="size-4 text-muted-foreground group-hover:text-primary"
                    />
                </span>
                <span
                    class="mt-3 block text-lg leading-snug font-semibold group-hover:text-primary"
                    ><span class="sr-only">Bài {{ lesson.number }}: </span
                    >{{ lesson.title_vi }}</span
                >
                <JaText
                    v-if="lesson.title_ja"
                    :text="lesson.title_ja"
                    class="mt-1 mb-3 block leading-[1.9] wrap-anywhere break-keep text-foreground/80"
                />
                <span
                    class="mt-auto flex flex-wrap gap-x-4 border-t pt-3 text-sm text-muted-foreground"
                >
                    <span
                        ><b class="text-foreground">{{
                            lesson.grammar_points_count ?? 0
                        }}</b>
                        mẫu ngữ pháp</span
                    >
                    <span
                        ><b class="text-foreground">{{
                            lesson.vocabulary_count ?? 0
                        }}</b>
                        từ vựng</span
                    >
                </span>
            </Link>
        </li>
    </ol>
</template>
