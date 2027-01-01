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

defineProps<{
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
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        :title="`Bài ${lesson.number}: ${lesson.title_vi}`"
        :subtitle-ja="lesson.title_ja"
        :description="lesson.summary_vi"
    >
        <template #eyebrow>
            <Link :href="level.url" class="hover:underline">{{
                level.code
            }}</Link>
            <span aria-hidden="true">·</span>
            <span
                ><b>{{ grammar.length }}</b> mẫu ngữ pháp ·
                <b>{{ vocabulary.length }}</b> từ vựng</span
            >
        </template>
    </PageHeader>

    <section aria-labelledby="lesson-grammar" class="mt-10">
        <h2
            id="lesson-grammar"
            class="flex items-center gap-2 text-2xl font-bold"
        >
            <Shapes class="size-6 text-primary" aria-hidden="true" />
            Ngữ pháp
        </h2>
        <p v-if="grammar.length === 0" class="mt-3 text-muted-foreground">
            Chưa có mẫu ngữ pháp nào được xuất bản cho bài này.
        </p>
        <GrammarList v-else :items="grammar" class="mt-5" />
    </section>

    <section aria-labelledby="lesson-vocabulary" class="mt-10">
        <h2
            id="lesson-vocabulary"
            class="flex items-center gap-2 text-2xl font-bold"
        >
            <BookText class="size-6 text-highlight" aria-hidden="true" />
            Từ vựng
        </h2>
        <p v-if="vocabulary.length === 0" class="mt-3 text-muted-foreground">
            Chưa có từ vựng nào được xuất bản cho bài này.
        </p>
        <template v-else>
            <div
                class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-secondary/50 p-4"
            >
                <AddToReview :review="review" :total="vocabulary.length" />
                <Link
                    v-if="practice_url"
                    :href="practice_url"
                    class="inline-flex items-center gap-2 rounded-xl border-2 border-primary/30 bg-card px-4 py-2 text-sm font-bold text-primary hover:border-primary"
                >
                    <Dumbbell class="size-4" aria-hidden="true" />
                    Luyện từ vựng bài này
                </Link>
            </div>
            <div
                v-if="practice_url && vocabulary.some((word) => word.audio)"
                class="mt-3 grid gap-3 sm:grid-cols-2"
            >
                <Link
                    :href="`${practice_url}?che-do=nghe`"
                    class="flex items-center gap-4 rounded-2xl bg-hero p-5 text-hero-foreground transition-opacity hover:opacity-90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                >
                    <Headphones class="size-8 shrink-0" aria-hidden="true" />
                    <span>
                        <span class="block text-lg font-bold">Luyện nghe</span>
                        <span class="text-hero-foreground/80"
                            >Nghe từ, nghe câu và chép lại</span
                        >
                    </span>
                </Link>
                <Link
                    :href="`${practice_url}?che-do=phat-am`"
                    class="flex items-center gap-4 rounded-2xl bg-hero p-5 text-hero-foreground transition-opacity hover:opacity-90 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                >
                    <Mic class="size-8 shrink-0" aria-hidden="true" />
                    <span>
                        <span class="block text-lg font-bold"
                            >Luyện phát âm</span
                        >
                        <span class="text-hero-foreground/80"
                            >Thu âm giọng mình, so với giọng mẫu</span
                        >
                    </span>
                </Link>
            </div>
            <VocabularyList :words="vocabulary" class="mt-5" />
        </template>
    </section>

    <section
        v-if="exercises.length > 0"
        aria-labelledby="lesson-exercises"
        class="mt-10"
    >
        <h2
            id="lesson-exercises"
            class="flex items-center gap-2 text-2xl font-bold"
        >
            <PencilLine class="size-6 text-highlight" aria-hidden="true" />
            Bài tập
        </h2>
        <ExerciseLinks :items="exercises" class="mt-5" />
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
