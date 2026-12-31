<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import ExampleSentence from '@/components/japanese/ExampleSentence.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import type { Seo, VocabularyDetail } from '@/types/content';

defineProps<{ word: VocabularyDetail; seo: Seo }>();
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <p class="flex flex-wrap gap-2 text-sm text-muted-foreground">
            <Link :href="word.level.url" class="hover:underline">{{
                word.level.code
            }}</Link>
            <template v-if="word.lesson">
                <span aria-hidden="true">·</span>
                <Link :href="word.lesson.url" class="hover:underline"
                    >Bài {{ word.lesson.number }}</Link
                >
            </template>
        </p>

        <h1 class="mt-2 text-4xl font-semibold">
            <ruby v-if="word.kanji" lang="ja" class="font-ja"
                >{{ word.kanji }}<rp>(</rp
                ><rt>{{ word.hiragana ?? word.katakana }}</rt><rp>)</rp></ruby
            >
            <span v-else lang="ja" class="font-ja">{{
                word.hiragana ?? word.katakana
            }}</span>
        </h1>
        <p class="mt-3 text-2xl">{{ word.meaning_vi }}</p>

        <dl
            class="mt-6 grid grid-cols-2 gap-4 rounded-lg border p-4 text-sm sm:grid-cols-4"
        >
            <div>
                <dt class="text-muted-foreground">Romaji</dt>
                <dd class="mt-1 font-medium">{{ word.romaji }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Loại từ</dt>
                <dd class="mt-1 font-medium">{{ word.word_type_label }}</dd>
            </div>
            <div v-if="word.verb_group_label">
                <dt class="text-muted-foreground">Nhóm động từ</dt>
                <dd class="mt-1 font-medium">{{ word.verb_group_label }}</dd>
            </div>
            <div v-if="word.katakana && word.hiragana">
                <dt class="text-muted-foreground">Katakana</dt>
                <dd lang="ja" class="mt-1 font-ja font-medium">
                    {{ word.katakana }}
                </dd>
            </div>
        </dl>

        <p v-if="word.note_vi" class="mt-4 text-sm">{{ word.note_vi }}</p>

        <section v-if="word.examples.length > 0" class="mt-8">
            <h2 class="text-xl font-semibold">Câu ví dụ</h2>
            <ol class="mt-3 space-y-4">
                <li
                    v-for="(example, index) in word.examples"
                    :key="index"
                    class="rounded-lg border p-4"
                >
                    <ExampleSentence :example="example" />
                </li>
            </ol>
        </section>

        <section v-if="word.related.length > 0" class="mt-8">
            <h2 class="text-xl font-semibold">Từ liên quan</h2>
            <VocabularyList :words="word.related" class="mt-3" />
        </section>
    </article>
</template>
