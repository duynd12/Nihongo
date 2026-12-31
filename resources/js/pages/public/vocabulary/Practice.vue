<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import {
    ArrowRight,
    CircleCheck,
    CircleX,
    RotateCcw,
    Trophy,
} from '@lucide/vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import WordForm from '@/components/vocabulary/WordForm.vue';
import { usePracticeRound } from '@/composables/usePracticeRound';
import type { Seo } from '@/types/content';
import type {
    PracticeItem,
    PracticeModeOption,
    PracticeOption,
} from '@/types/srs';

const props = defineProps<{
    lesson: {
        number: number;
        title_vi: string;
        url: string;
        level_code: string;
    };
    modes: PracticeModeOption[];
    mode: string;
    items: PracticeItem[];
    practice_url: string;
    seo: Seo;
}>();

const {
    index,
    current,
    chosen,
    answered,
    isCorrect,
    correct,
    flipped,
    remembered,
    toRetry,
    finished,
    total,
    choose,
    flip,
    selfGrade,
    next,
} = usePracticeRound(props.items);

const isFlashcard = props.mode === 'the-nho';

function modeUrl(value: string) {
    return `${props.practice_url}?che-do=${value}`;
}

function restart() {
    router.visit(modeUrl(props.mode), { preserveScroll: false });
}

function optionKana(option: PracticeOption) {
    return 'kana' in option ? option.kana : '';
}

function optionClass(i: number) {
    if (!answered.value) {
        return 'border-border hover:border-primary hover:bg-primary/5';
    }

    if (i === current.value?.answer) {
        return 'border-success bg-success/10 text-success';
    }

    return i === chosen.value
        ? 'border-destructive bg-destructive/10 text-destructive'
        : 'border-border opacity-60';
}
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="mx-auto max-w-2xl">
        <header>
            <p class="text-sm font-semibold text-primary">
                <Link :href="lesson.url" class="hover:underline"
                    >{{ lesson.level_code }} · Bài {{ lesson.number }}:
                    {{ lesson.title_vi }}</Link
                >
            </p>
            <h1 class="mt-1 text-3xl font-bold">Luyện từ vựng</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Tự kiểm tra nhanh, <b>không lưu kết quả</b>. Muốn hệ thống nhắc
                ôn đúng lúc, hãy thêm từ vào <b>ôn tập</b> từ trang bài học.
            </p>
        </header>

        <nav aria-label="Chế độ luyện tập" class="mt-5 flex flex-wrap gap-2">
            <Link
                v-for="option in modes"
                :key="option.value"
                :href="modeUrl(option.value)"
                :title="option.description"
                :aria-current="option.value === mode ? 'page' : undefined"
                class="rounded-xl border-2 px-3 py-1.5 text-sm font-semibold transition hover:border-primary aria-[current=page]:border-primary aria-[current=page]:bg-primary aria-[current=page]:text-primary-foreground"
                >{{ option.label }}</Link
            >
        </nav>

        <div
            v-if="!finished"
            class="mt-6 h-2 overflow-hidden rounded-full bg-secondary"
            role="progressbar"
            :aria-valuenow="index"
            :aria-valuemax="total"
            aria-label="Tiến độ"
        >
            <div
                class="h-full rounded-full bg-primary transition-all"
                :style="{ width: `${(index / total) * 100}%` }"
            />
        </div>

        <section
            v-if="current && !finished"
            class="mt-4 rounded-3xl border-2 border-primary/15 bg-card p-6 shadow-sm"
            aria-live="polite"
        >
            <p class="text-xs font-bold text-muted-foreground">
                Câu {{ index + 1 }} / {{ total }}
            </p>

            <!-- Prompt -->
            <div class="mt-4 text-center">
                <p
                    v-if="current.prompt.kind === 'word'"
                    class="text-5xl font-bold"
                >
                    <WordForm
                        :kanji="current.prompt.kanji"
                        :kana="current.prompt.kana"
                        :show-reading="!isFlashcard || flipped"
                    />
                </p>
                <p
                    v-else-if="current.prompt.kind === 'meaning'"
                    class="text-3xl font-bold text-primary"
                >
                    {{ current.prompt.meaning_vi }}
                </p>
                <div
                    v-else-if="current.prompt.kind === 'audio'"
                    class="flex flex-col items-center gap-2"
                >
                    <AudioButton
                        v-if="current.prompt.audio_url"
                        :key="current.key"
                        :src="current.prompt.audio_url"
                        label="Nghe từ cần chọn"
                        class="size-16!"
                    />
                    <p class="text-sm text-muted-foreground">
                        Nghe và chọn từ đúng
                    </p>
                </div>
                <img
                    v-else-if="current.prompt.kind === 'image'"
                    :src="current.prompt.image.url"
                    :alt="current.prompt.image.alt_vi ?? ''"
                    class="mx-auto h-40 w-auto rounded-2xl object-contain"
                />
                <div v-else-if="current.prompt.kind === 'sentence'">
                    <p lang="ja" class="font-ja text-2xl leading-loose">
                        <JaText
                            v-if="answered"
                            :text="current.prompt.sentence_ja"
                        />
                        <template v-else>{{ current.prompt.blanked }}</template>
                    </p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ current.prompt.translation_vi }}
                    </p>
                </div>
            </div>

            <!-- Flashcard -->
            <div v-if="isFlashcard" class="mt-6 text-center">
                <template v-if="flipped">
                    <p class="text-2xl font-bold text-primary">
                        {{ current.word.meaning_vi }}
                    </p>
                    <p class="mt-1 text-sm text-muted-foreground">
                        {{ current.word.romaji }} ·
                        <b>{{ current.word.word_type_label }}</b>
                    </p>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <button
                            type="button"
                            class="rounded-2xl border-2 border-destructive/40 px-4 py-3 font-bold text-destructive hover:bg-destructive hover:text-white"
                            @click="selfGrade(false)"
                        >
                            Chưa nhớ
                        </button>
                        <button
                            type="button"
                            class="rounded-2xl border-2 border-success/40 px-4 py-3 font-bold text-success hover:bg-success hover:text-white"
                            @click="selfGrade(true)"
                        >
                            Đã nhớ
                        </button>
                    </div>
                </template>
                <button
                    v-else
                    type="button"
                    class="w-full rounded-2xl bg-primary px-4 py-3 font-bold text-primary-foreground hover:bg-primary/90"
                    @click="flip"
                >
                    Lật thẻ
                </button>
            </div>

            <!-- Choices -->
            <template v-else>
                <ul class="mt-6 grid gap-2 sm:grid-cols-2">
                    <li v-for="(option, i) in current.options" :key="i">
                        <button
                            type="button"
                            :disabled="answered"
                            class="flex min-h-14 w-full items-center gap-3 rounded-2xl border-2 bg-card px-4 py-2 text-left font-semibold transition"
                            :class="optionClass(i)"
                            @click="choose(i)"
                        >
                            <span
                                class="grid size-7 shrink-0 place-items-center rounded-lg bg-secondary text-xs font-bold text-secondary-foreground"
                                >{{ 'ABCD'[i] }}</span
                            >
                            <span v-if="'meaning_vi' in option">{{
                                option.meaning_vi
                            }}</span>
                            <span v-else class="text-xl">
                                <WordForm
                                    :kanji="option.kanji"
                                    :kana="optionKana(option)"
                                />
                            </span>
                        </button>
                    </li>
                </ul>

                <div
                    v-if="answered"
                    role="status"
                    class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border-l-4 p-4"
                    :class="
                        isCorrect
                            ? 'border-success bg-success/10'
                            : 'border-destructive bg-destructive/10'
                    "
                >
                    <div>
                        <p
                            class="flex items-center gap-2 font-bold"
                            :class="
                                isCorrect ? 'text-success' : 'text-destructive'
                            "
                        >
                            <CircleCheck
                                v-if="isCorrect"
                                class="size-5"
                                aria-hidden="true"
                            />
                            <CircleX v-else class="size-5" aria-hidden="true" />
                            {{ isCorrect ? 'Chính xác!' : 'Chưa đúng' }}
                        </p>
                        <p class="mt-1 text-sm">
                            <b lang="ja" class="font-ja">{{
                                current.word.kanji ??
                                current.word.hiragana ??
                                current.word.katakana
                            }}</b>
                            ({{ current.word.romaji }}) nghĩa là
                            <b>{{ current.word.meaning_vi }}</b>
                        </p>
                    </div>
                    <button
                        v-focus
                        type="button"
                        class="inline-flex items-center gap-1 rounded-xl bg-primary px-4 py-2 font-bold text-primary-foreground hover:bg-primary/90"
                        @click="next"
                    >
                        Tiếp
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>
                </div>
            </template>
        </section>

        <section
            v-else
            class="mt-6 rounded-3xl border-2 border-success/30 bg-success/5 px-6 py-8 text-center"
        >
            <Trophy class="mx-auto size-10 text-success" aria-hidden="true" />
            <h2 class="mt-3 text-2xl font-bold">
                <template v-if="isFlashcard"
                    >Bạn nhớ <b class="text-success">{{ remembered }}</b> /
                    {{ total }} từ</template
                >
                <template v-else
                    >Đúng <b class="text-success">{{ correct }}</b> /
                    {{ total }} câu</template
                >
            </h2>
            <div v-if="toRetry.length > 0" class="mt-4 text-left">
                <p class="text-sm font-bold">Nên xem lại:</p>
                <ul class="mt-2 flex flex-wrap gap-2">
                    <li v-for="item in toRetry" :key="item.key">
                        <Link
                            :href="item.word.url"
                            class="inline-block rounded-xl border bg-card px-3 py-1.5 text-sm hover:border-primary"
                            ><b lang="ja" class="font-ja">{{
                                item.word.kanji ??
                                item.word.hiragana ??
                                item.word.katakana
                            }}</b>
                            · {{ item.word.meaning_vi }}</Link
                        >
                    </li>
                </ul>
            </div>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 font-bold text-primary-foreground hover:bg-primary/90"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" />
                    Làm vòng mới
                </button>
                <Link
                    :href="lesson.url"
                    class="rounded-xl border-2 px-4 py-2 font-bold hover:border-primary"
                    >Về bài học</Link
                >
            </div>
        </section>
    </div>
</template>
