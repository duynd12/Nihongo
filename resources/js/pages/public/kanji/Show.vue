<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import KanjiReadingsGuide from '@/components/public/KanjiReadingsGuide.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import type {
    KanjiDetail,
    KanjiSummary,
    Seo,
    VocabularySummary,
} from '@/types/content';

defineProps<{
    kanji: KanjiDetail;
    vocabulary: VocabularySummary[];
    previous: KanjiSummary | null;
    next: KanjiSummary | null;
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <header
            class="-mx-4 flex flex-wrap items-center gap-6 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8"
        >
            <h1
                lang="ja"
                class="grid size-36 shrink-0 place-items-center rounded-3xl border-2 border-primary/20 bg-card font-ja text-8xl font-bold shadow-sm"
            >
                {{ kanji.character }}
            </h1>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-primary">
                    <Link :href="kanji.level.url" class="hover:underline">{{
                        kanji.level.code
                    }}</Link>
                    · {{ kanji.topic_label }}
                </p>
                <p class="mt-2 text-3xl font-bold text-primary">
                    {{ kanji.han_viet }}
                </p>
                <p class="mt-1 text-xl font-bold">{{ kanji.meaning_vi }}</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    <b class="text-foreground">{{ kanji.stroke_count }}</b> nét
                </p>
            </div>
        </header>

        <dl class="mt-6 grid gap-4 sm:grid-cols-2">
            <div
                v-for="reading in [
                    {
                        label: 'Âm on',
                        hint: 'gốc Trung Quốc, hay dùng trong từ ghép',
                        values: kanji.on_readings,
                    },
                    {
                        label: 'Âm kun',
                        hint: 'gốc Nhật, hay dùng khi đứng một mình',
                        values: kanji.kun_readings,
                    },
                ]"
                :key="reading.label"
                class="rounded-2xl border bg-card p-5 shadow-sm"
            >
                <dt class="text-sm text-muted-foreground">
                    <b class="text-foreground">{{ reading.label }}</b> ·
                    {{ reading.hint }}
                </dt>
                <dd class="mt-3 flex flex-wrap gap-2">
                    <span
                        v-for="value in reading.values"
                        :key="value"
                        lang="ja"
                        class="rounded-xl bg-secondary px-3 py-1 font-ja text-lg font-bold text-secondary-foreground"
                        >{{ value }}</span
                    >
                    <span
                        v-if="reading.values.length === 0"
                        class="text-sm text-muted-foreground"
                        >Không dùng ở trình độ này</span
                    >
                </dd>
            </div>
        </dl>

        <KanjiReadingsGuide class="mt-4" />

        <section
            v-if="kanji.mnemonic_html"
            class="mt-4 rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-4"
        >
            <h2 class="font-bold">Mẹo nhớ</h2>
            <!-- Server-rendered by SafeMarkdown: raw HTML escaped, unsafe links removed. -->
            <!-- eslint-disable-next-line vue/no-v-html -->
            <div class="content-prose mt-1" v-html="kanji.mnemonic_html" />
        </section>

        <p
            v-if="kanji.note_vi"
            class="mt-4 rounded-xl border bg-card p-4 text-sm"
        >
            <b>Lưu ý:</b> <JaText :text="kanji.note_vi" lang="vi" />
        </p>

        <section v-if="kanji.words.length > 0" class="mt-8">
            <h2 class="text-xl font-bold">Từ ví dụ</h2>
            <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                <li
                    v-for="word in kanji.words"
                    :key="word.word_ja"
                    class="rounded-2xl border bg-card p-4 shadow-sm"
                >
                    <JaText
                        :text="word.word_ja"
                        as="p"
                        class="text-2xl leading-loose font-bold"
                    />
                    <p class="font-semibold">{{ word.meaning_vi }}</p>
                    <p
                        v-if="word.romaji"
                        class="text-sm text-muted-foreground italic"
                    >
                        {{ word.romaji }}
                    </p>
                </li>
            </ul>
        </section>

        <section v-if="vocabulary.length > 0" class="mt-8">
            <h2 class="text-xl font-bold">
                Từ vựng trong bài học có chữ
                <span lang="ja" class="font-ja text-primary">{{
                    kanji.character
                }}</span>
            </h2>
            <VocabularyList :words="vocabulary" class="mt-3" />
        </section>

        <nav
            aria-label="Kanji trước và sau"
            class="mt-8 flex items-center justify-between gap-3"
        >
            <Link
                v-if="previous"
                :href="previous.url"
                rel="prev"
                class="inline-flex items-center gap-2 rounded-xl border bg-card px-4 py-2 font-semibold text-primary hover:border-primary"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span lang="ja" class="font-ja text-xl">{{
                    previous.character
                }}</span>
                {{ previous.han_viet }}
            </Link>
            <span v-else />
            <Link
                v-if="next"
                :href="next.url"
                rel="next"
                class="inline-flex items-center gap-2 rounded-xl border bg-card px-4 py-2 font-semibold text-primary hover:border-primary"
            >
                <span lang="ja" class="font-ja text-xl">{{
                    next.character
                }}</span>
                {{ next.han_viet }}
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </nav>
    </article>
</template>
