<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AudioButton from '@/components/japanese/AudioButton.vue';
import ExampleSentence from '@/components/japanese/ExampleSentence.vue';
import JaText from '@/components/japanese/JaText.vue';
import PitchAccent from '@/components/japanese/PitchAccent.vue';
import SpeakPractice from '@/components/practice/SpeakPractice.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import AddToReview from '@/components/srs/AddToReview.vue';
import type { Seo, VocabularyDetail } from '@/types/content';
import type { DeckStatus } from '@/types/srs';

defineProps<{ word: VocabularyDetail; review: DeckStatus | null; seo: Seo }>();
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <header class="-mx-4 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8">
            <p class="flex flex-wrap gap-2 text-sm font-semibold text-primary">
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

            <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-5xl font-bold">
                        <ruby v-if="word.kanji" lang="ja" class="font-ja"
                            >{{ word.kanji }}<rp>(</rp
                            ><rt>{{ word.hiragana ?? word.katakana }}</rt
                            ><rp>)</rp></ruby
                        >
                        <span v-else lang="ja" class="font-ja">{{
                            word.hiragana ?? word.katakana
                        }}</span>
                    </h1>
                    <p
                        class="mt-4 flex items-center gap-3 text-2xl font-bold text-primary"
                    >
                        {{ word.meaning_vi }}
                        <AudioButton
                            v-if="word.audio"
                            :src="word.audio.url"
                            label="Nghe cách đọc"
                        />
                        <AudioButton
                            v-if="word.audio"
                            :src="word.audio.url"
                            slow
                            label="Nghe chậm"
                        />
                    </p>
                </div>
                <img
                    v-if="word.image"
                    :src="word.image.url"
                    :alt="word.image.alt_vi ?? ''"
                    :width="word.image.width ?? undefined"
                    :height="word.image.height ?? undefined"
                    loading="lazy"
                    decoding="async"
                    class="h-36 w-auto max-w-full rounded-2xl border bg-card object-contain shadow-sm"
                />
            </div>
        </header>

        <AddToReview :review="review" :total="1" class="mt-5" />

        <dl
            class="mt-6 grid grid-cols-2 gap-4 rounded-2xl border bg-card p-5 text-sm shadow-sm sm:grid-cols-4"
        >
            <div>
                <dt class="text-muted-foreground">Romaji</dt>
                <dd class="mt-1 font-bold">{{ word.romaji }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Loại từ</dt>
                <dd class="mt-1 font-bold">{{ word.word_type_label }}</dd>
            </div>
            <div v-if="word.verb_group_label">
                <dt class="text-muted-foreground">Nhóm động từ</dt>
                <dd class="mt-1 font-bold">{{ word.verb_group_label }}</dd>
            </div>
            <div v-if="word.katakana && word.hiragana">
                <dt class="text-muted-foreground">Katakana</dt>
                <dd lang="ja" class="mt-1 font-ja font-bold">
                    {{ word.katakana }}
                </dd>
            </div>
        </dl>

        <p
            v-if="word.note_vi"
            class="mt-4 rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-4 text-sm"
        >
            <b>Lưu ý:</b> <JaText :text="word.note_vi" lang="vi" />
        </p>

        <section v-if="word.audio" class="mt-8">
            <h2 class="text-xl font-bold">Luyện phát âm</h2>
            <PitchAccent
                :kana="word.hiragana ?? word.katakana ?? ''"
                :accent="word.pitch_accent"
                class="mt-3"
            />
            <SpeakPractice :sample-url="word.audio.url" class="mt-4" />
        </section>

        <section v-if="word.examples.length > 0" class="mt-8">
            <h2 class="text-xl font-bold">Câu ví dụ</h2>
            <ol class="mt-3 space-y-4">
                <li
                    v-for="(example, index) in word.examples"
                    :key="index"
                    class="rounded-2xl border bg-card p-4 shadow-sm"
                >
                    <ExampleSentence :example="example" />
                </li>
            </ol>
        </section>

        <section v-if="word.related.length > 0" class="mt-8">
            <h2 class="text-xl font-bold">Từ liên quan</h2>
            <VocabularyList :words="word.related" class="mt-3" />
        </section>
    </article>
</template>
