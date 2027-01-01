<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BookText,
    ChevronLeft,
    ChevronRight,
    Dumbbell,
    Headphones,
    Mic,
    PencilLine,
    Shapes,
} from '@lucide/vue';
import { computed } from 'vue';
import ExerciseLinks from '@/components/public/ExerciseLinks.vue';
import GrammarList from '@/components/public/GrammarList.vue';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import LessonComplete from '@/components/progress/LessonComplete.vue';
import AddToReview from '@/components/srs/AddToReview.vue';
import type {
    ExerciseLink,
    GrammarSummary,
    LessonLink,
    LessonSummary,
    Seo,
    VocabularySummary,
} from '@/types/content';
import type { DeckStatus } from '@/types/srs';

const props = defineProps<{
    lesson: LessonSummary;
    level: { code: string; title_vi: string; url: string };
    grammar: GrammarSummary[];
    vocabulary: VocabularySummary[];
    previous: LessonLink | null;
    next: LessonLink | null;
    exercises: ExerciseLink[];
    practice_url: string | null;
    review: DeckStatus | null;
    progress: { completed: boolean; complete_url: string } | null;
    seo: Seo;
}>();

/** Jump links: a lesson is long, and learners often come back for one part only. */
const parts = computed(() =>
    [
        {
            label: 'Ngữ pháp',
            count: props.grammar.length,
            href: '#lesson-grammar',
        },
        {
            label: 'Từ vựng',
            count: props.vocabulary.length,
            href: '#lesson-vocabulary',
        },
        {
            label: 'Bài tập',
            count: props.exercises.length,
            href: '#lesson-exercises',
        },
    ].filter((part) => part.count > 0),
);

const practices = computed(() => {
    const url = props.practice_url ?? '';
    const words = {
        label: 'Luyện từ vựng',
        hint: 'Lật thẻ và chọn nghĩa',
        href: url,
        icon: Dumbbell,
    };

    return props.vocabulary.some((word) => word.audio)
        ? [
              words,
              {
                  label: 'Luyện nghe',
                  hint: 'Nghe từ, nghe câu và chép lại',
                  href: `${url}?che-do=nghe`,
                  icon: Headphones,
              },
              {
                  label: 'Luyện phát âm',
                  hint: 'Thu âm và so với giọng mẫu',
                  href: `${url}?che-do=phat-am`,
                  icon: Mic,
              },
          ]
        : [words];
});
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        :title="`Bài ${lesson.number}: ${lesson.title_vi}`"
        :subtitle-ja="lesson.title_ja"
        :description="lesson.summary_vi"
    >
        <template #eyebrow>
            <Link :href="level.url" class="hover:underline"
                >Trình độ {{ level.code }}</Link
            >
        </template>
        <nav aria-label="Trong bài này" class="mt-4 flex flex-wrap gap-2">
            <a
                v-for="part in parts"
                :key="part.href"
                :href="part.href"
                class="press inline-flex min-h-10 items-center gap-2 rounded-lg border bg-card px-3.5 font-medium hover:border-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
            >
                {{ part.label }}
                <b class="text-primary">{{ part.count }}</b>
            </a>
        </nav>
    </PageHeader>

    <section aria-labelledby="lesson-grammar" class="mt-10">
        <h2
            id="lesson-grammar"
            class="flex scroll-mt-28 items-center gap-2 text-xl font-bold"
        >
            <Shapes class="size-5 text-primary" aria-hidden="true" />
            Ngữ pháp
        </h2>
        <p v-if="grammar.length === 0" class="mt-3 text-muted-foreground">
            Chưa có mẫu ngữ pháp nào được xuất bản cho bài này.
        </p>
        <GrammarList v-else :items="grammar" class="mt-4" />
    </section>

    <section aria-labelledby="lesson-vocabulary" class="mt-10">
        <h2
            id="lesson-vocabulary"
            class="flex scroll-mt-28 items-center gap-2 text-xl font-bold"
        >
            <BookText class="size-5 text-primary" aria-hidden="true" />
            Từ vựng
        </h2>
        <p v-if="vocabulary.length === 0" class="mt-3 text-muted-foreground">
            Chưa có từ vựng nào được xuất bản cho bài này.
        </p>
        <template v-else>
            <AddToReview
                :review="review"
                :total="vocabulary.length"
                class="mt-4"
            />
            <ul
                v-if="practice_url"
                class="mt-5 grid gap-3"
                :class="{ 'sm:grid-cols-3': practices.length > 1 }"
            >
                <li v-for="practice in practices" :key="practice.label">
                    <Link
                        :href="practice.href"
                        class="press flex h-full items-center gap-4 rounded-xl border bg-card px-4 py-3 hover:border-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    >
                        <component
                            :is="practice.icon"
                            class="size-5 shrink-0 text-primary"
                            aria-hidden="true"
                        />
                        <span>
                            <span class="block leading-snug font-semibold">{{
                                practice.label
                            }}</span>
                            <span class="text-sm text-muted-foreground">{{
                                practice.hint
                            }}</span>
                        </span>
                    </Link>
                </li>
            </ul>
            <VocabularyList :words="vocabulary" class="mt-4" />
        </template>
    </section>

    <section
        v-if="exercises.length > 0"
        aria-labelledby="lesson-exercises"
        class="mt-10"
    >
        <h2
            id="lesson-exercises"
            class="flex scroll-mt-28 items-center gap-2 text-xl font-bold"
        >
            <PencilLine class="size-5 text-primary" aria-hidden="true" />
            Bài tập
        </h2>
        <ExerciseLinks :items="exercises" class="mt-4" />
    </section>

    <LessonComplete
        v-if="progress"
        :progress="progress"
        :lesson-number="lesson.number"
        class="mt-12"
    />

    <nav
        aria-label="Bài trước và bài sau"
        class="mt-12 grid gap-3 sm:grid-cols-2"
    >
        <Link
            v-if="previous"
            :href="previous.url"
            class="flex items-center gap-3 rounded-2xl border bg-card p-4 hover:border-primary"
        >
            <ChevronLeft class="size-5 text-primary" aria-hidden="true" />
            <span>
                <span class="block text-sm text-muted-foreground"
                    >Bài trước</span
                >
                <span class="font-bold"
                    >Bài {{ previous.number }}: {{ previous.title_vi }}</span
                >
            </span>
        </Link>
        <span v-else />
        <Link
            v-if="next"
            :href="next.url"
            class="flex items-center justify-end gap-3 rounded-2xl border bg-card p-4 text-right hover:border-primary"
        >
            <span>
                <span class="block text-sm text-muted-foreground">{{
                    next.level_code && next.level_code !== level.code
                        ? `Hoàn thành ${level.code}, học tiếp ${next.level_code}`
                        : 'Bài sau'
                }}</span>
                <span class="font-bold"
                    >Bài {{ next.number }}: {{ next.title_vi }}</span
                >
            </span>
            <ChevronRight class="size-5 text-primary" aria-hidden="true" />
        </Link>
    </nav>
</template>
