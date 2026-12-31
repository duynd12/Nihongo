<script setup lang="ts">
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import WordForm from '@/components/vocabulary/WordForm.vue';
import type { ReviewCard } from '@/types/srs';

/**
 * Front: the Japanese word (recognition) or the Vietnamese meaning (recall).
 * Back: everything, so the learner can judge their own answer.
 */
defineProps<{ card: ReviewCard; revealed: boolean }>();
</script>

<template>
    <article
        class="rounded-3xl border-2 border-primary/15 bg-card px-6 py-8 text-center shadow-sm"
        :aria-label="`Thẻ ${card.direction_label}`"
    >
        <p class="text-xs font-bold tracking-wide text-primary uppercase">
            {{ card.direction_label }} ·
            <span class="text-muted-foreground">{{ card.state_label }}</span>
        </p>

        <div class="mt-6 min-h-24">
            <p v-if="!card.asks_for_japanese" class="text-5xl font-bold">
                <WordForm
                    :kanji="card.word.kanji"
                    :kana="card.word.hiragana ?? card.word.katakana ?? ''"
                    :show-reading="revealed"
                />
            </p>
            <template v-else>
                <p class="text-3xl font-bold text-primary">
                    {{ card.word.meaning_vi }}
                </p>
                <p class="mt-2 text-sm text-muted-foreground">
                    Từ tiếng Nhật là gì?
                </p>
            </template>
        </div>

        <div
            v-if="revealed"
            class="mt-6 space-y-3 border-t border-dashed pt-6"
            aria-live="polite"
        >
            <p v-if="card.asks_for_japanese" class="text-4xl font-bold">
                <WordForm
                    :kanji="card.word.kanji"
                    :kana="card.word.hiragana ?? card.word.katakana ?? ''"
                />
            </p>
            <p v-else class="text-2xl font-bold text-primary">
                {{ card.word.meaning_vi }}
            </p>
            <p
                class="flex items-center justify-center gap-2 text-sm text-muted-foreground"
            >
                <span
                    >{{ card.word.romaji }} ·
                    <b>{{ card.word.word_type_label }}</b></span
                >
                <AudioButton
                    v-if="card.word.audio"
                    :src="card.word.audio.url"
                    label="Nghe cách đọc"
                />
            </p>
            <img
                v-if="card.word.image"
                :src="card.word.image.url"
                :alt="card.word.image.alt_vi ?? ''"
                class="mx-auto h-28 w-auto rounded-xl object-contain"
            />
            <div
                v-if="card.word.example"
                class="mx-auto max-w-md rounded-xl bg-secondary/60 p-3 text-left"
            >
                <JaText
                    :text="card.word.example.sentence_ja"
                    as="p"
                    class="leading-loose"
                />
                <p class="text-sm text-muted-foreground">
                    {{ card.word.example.translation_vi }}
                </p>
            </div>
            <a
                :href="card.word.url"
                target="_blank"
                class="inline-block text-sm font-semibold text-primary underline-offset-4 hover:underline"
                >Xem chi tiết từ</a
            >
        </div>
    </article>
</template>
