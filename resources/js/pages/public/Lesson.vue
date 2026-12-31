<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import GrammarList from '@/components/public/GrammarList.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import type {
    GrammarSummary,
    LessonLink,
    LessonSummary,
    Seo,
    VocabularySummary,
} from '@/types/content';

defineProps<{
    lesson: LessonSummary;
    level: { code: string; title_vi: string; url: string };
    grammar: GrammarSummary[];
    vocabulary: VocabularySummary[];
    previous: LessonLink | null;
    next: LessonLink | null;
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <p class="text-sm text-muted-foreground">{{ level.code }}</p>
    <h1 class="mt-1 text-3xl font-semibold tracking-tight">
        Bài {{ lesson.number }}: {{ lesson.title_vi }}
    </h1>
    <JaText
        v-if="lesson.title_ja"
        :text="lesson.title_ja"
        as="p"
        class="mt-1 text-lg text-muted-foreground"
    />
    <p v-if="lesson.summary_vi" class="mt-3 max-w-2xl text-muted-foreground">
        {{ lesson.summary_vi }}
    </p>

    <section aria-labelledby="lesson-grammar" class="mt-8">
        <h2 id="lesson-grammar" class="text-xl font-semibold">Ngữ pháp</h2>
        <p
            v-if="grammar.length === 0"
            class="mt-3 text-sm text-muted-foreground"
        >
            Chưa có mẫu ngữ pháp nào được xuất bản cho bài này.
        </p>
        <GrammarList v-else :items="grammar" class="mt-4" />
    </section>

    <section aria-labelledby="lesson-vocabulary" class="mt-8">
        <h2 id="lesson-vocabulary" class="text-xl font-semibold">Từ vựng</h2>
        <p
            v-if="vocabulary.length === 0"
            class="mt-3 text-sm text-muted-foreground"
        >
            Chưa có từ vựng nào được xuất bản cho bài này.
        </p>
        <VocabularyList v-else :words="vocabulary" class="mt-4" />
    </section>

    <nav
        aria-label="Bài trước và bài sau"
        class="mt-10 flex justify-between gap-4 border-t pt-4 text-sm"
    >
        <Link
            v-if="previous"
            :href="previous.url"
            class="inline-flex items-center gap-1 hover:underline"
        >
            <ChevronLeft class="size-4" aria-hidden="true" />
            Bài {{ previous.number }}: {{ previous.title_vi }}
        </Link>
        <span v-else />
        <Link
            v-if="next"
            :href="next.url"
            class="inline-flex items-center gap-1 text-right hover:underline"
        >
            Bài {{ next.number }}: {{ next.title_vi }}
            <ChevronRight class="size-4" aria-hidden="true" />
        </Link>
    </nav>
</template>
