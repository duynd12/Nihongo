<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import {
    ArrowRight,
    CircleCheck,
    CircleX,
    RotateCcw,
    Trophy,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import PitchAccent from '@/components/japanese/PitchAccent.vue';
import SpeakPractice from '@/components/practice/SpeakPractice.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import WordForm from '@/components/vocabulary/WordForm.vue';
import { usePracticeRound } from '@/composables/usePracticeRound';
import { isSameWord } from '@/lib/kana';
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
    groups: { value: string; label: string }[];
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
    answerTyped,
    flip,
    selfGrade,
    next,
} = usePracticeRound(props.items);

const isFlashcard = props.mode === 'the-nho';
const isSpeaking = props.items[0]?.prompt.kind === 'speak';
const isDictation = props.items[0]?.prompt.kind === 'dictation';

const currentMode = computed(() =>
    props.modes.find((option) => option.value === props.mode),
);
const groupModes = computed(() =>
    props.modes.filter((option) => option.group === currentMode.value?.group),
);
const firstModeOf = (group: string) =>
    props.modes.find((option) => option.group === group)?.value ?? props.mode;

const typed = ref('');

function checkTyped() {
    const word = current.value?.word;

    if (!word || typed.value.trim() === '') {
        return;
    }
    answerTyped(
        isSameWord(typed.value, {
            kanji: word.kanji,
            kana: word.hiragana ?? word.katakana ?? '',
            romaji: word.romaji,
        }),
    );
}

function nextItem() {
    typed.value = '';
    next();
}

function gradeSpeaking(good: boolean) {
    flip();
    selfGrade(good);
}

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
            <h1 class="mt-1 text-3xl font-bold">Luyện tập</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Tự kiểm tra nhanh, <b>không lưu kết quả</b>. Muốn hệ thống nhắc
                ôn đúng lúc, hãy thêm từ vào <b>ôn tập</b> từ trang bài học.
            </p>
        </header>

        <nav
            v-if="groups.length > 1"
            aria-label="Kỹ năng"
            class="mt-6 grid auto-cols-fr grid-flow-col rounded-2xl bg-secondary p-1"
        >
            <Link
                v-for="group in groups"
                :key="group.value"
                :href="modeUrl(firstModeOf(group.value))"
                :aria-current="
                    group.value === currentMode?.group ? 'page' : undefined
                "
                class="grid min-h-11 place-items-center rounded-xl px-2 text-center font-bold text-secondary-foreground transition-colors hover:text-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none aria-[current=page]:bg-card aria-[current=page]:text-primary aria-[current=page]:shadow-sm"
                >{{ group.label }}</Link
            >
        </nav>

        <nav aria-label="Chế độ luyện tập" class="mt-4 flex flex-wrap gap-2">
            <Link
                v-for="option in groupModes"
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
            <p class="text-sm font-bold text-muted-foreground">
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
                    v-else-if="
                        current.prompt.kind === 'audio' ||
                        current.prompt.kind === 'dictation'
                    "
                    class="flex flex-col items-center gap-3"
                >
                    <div class="flex items-center gap-3">
                        <AudioButton
                            :key="current.key"
                            :src="current.prompt.audio_url"
                            autoplay
                            label="Nghe"
                            class="size-20!"
                        />
                        <AudioButton
                            :key="`${current.key}-slow`"
                            :src="current.prompt.audio_url"
                            slow
                            label="Nghe chậm"
                        />
                    </div>
                    <p class="text-muted-foreground">
                        {{ currentMode?.description }}
                    </p>
                </div>
                <div v-else-if="current.prompt.kind === 'speak'">
                    <template v-if="current.word">
                        <p class="text-4xl font-bold">
                            <WordForm
                                :kanji="current.word.kanji"
                                :kana="
                                    current.word.hiragana ??
                                    current.word.katakana ??
                                    ''
                                "
                            />
                        </p>
                        <PitchAccent
                            :kana="
                                current.word.hiragana ??
                                current.word.katakana ??
                                ''
                            "
                            :accent="current.word.pitch_accent"
                            class="mt-4"
                        />
                        <p class="mt-3 text-lg font-semibold text-primary">
                            {{ current.word.meaning_vi }}
                        </p>
                    </template>
                    <template v-else-if="current.sentence">
                        <JaText
                            :text="current.sentence.sentence_ja"
                            as="p"
                            class="text-2xl leading-loose font-bold"
                        />
                        <p
                            v-if="current.sentence.romaji"
                            class="mt-1 text-muted-foreground"
                        >
                            {{ current.sentence.romaji }}
                        </p>
                        <JaText
                            :text="current.sentence.translation_vi"
                            as="p"
                            lang="vi"
                            class="mt-2 text-lg font-semibold text-primary"
                        />
                    </template>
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

            <!-- Speaking -->
            <div v-if="current.prompt.kind === 'speak'" class="mt-6">
                <SpeakPractice
                    :key="current.key"
                    :sample-url="current.prompt.audio_url"
                />
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        class="rounded-2xl border-2 px-4 py-3 font-bold hover:border-primary"
                        @click="gradeSpeaking(false)"
                    >
                        Cần luyện thêm
                    </button>
                    <button
                        type="button"
                        class="rounded-2xl border-2 border-success/40 px-4 py-3 font-bold text-success hover:bg-success hover:text-white"
                        @click="gradeSpeaking(true)"
                    >
                        Giống mẫu rồi
                    </button>
                </div>
            </div>

            <!-- Flashcard -->
            <div v-else-if="isFlashcard" class="mt-6 text-center">
                <template v-if="flipped && current.word">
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
                <form
                    v-if="isDictation"
                    class="mt-6 flex flex-wrap gap-2"
                    @submit.prevent="checkTyped"
                >
                    <label for="dictation" class="sr-only"
                        >Từ bạn nghe được</label
                    >
                    <input
                        id="dictation"
                        v-model="typed"
                        v-focus
                        lang="ja"
                        autocomplete="off"
                        autocapitalize="off"
                        spellcheck="false"
                        :readonly="answered"
                        placeholder="Ví dụ: がっこう hoặc gakkou…"
                        class="min-h-12 min-w-0 flex-1 rounded-xl border-2 border-input bg-card px-4 font-ja text-xl focus-visible:border-primary focus-visible:ring-3 focus-visible:ring-primary/20 focus-visible:outline-none"
                    />
                    <button
                        v-if="!answered"
                        type="submit"
                        class="min-h-12 rounded-xl bg-primary px-5 font-bold text-primary-foreground hover:bg-primary/90"
                    >
                        Kiểm tra
                    </button>
                </form>
                <ul
                    v-else
                    class="mt-6 grid gap-2"
                    :class="{ 'sm:grid-cols-2': current.word }"
                >
                    <li v-for="(option, i) in current.options" :key="i">
                        <button
                            type="button"
                            :disabled="answered"
                            class="flex min-h-14 w-full items-center gap-3 rounded-2xl border-2 bg-card px-4 py-2 text-left font-semibold transition"
                            :class="optionClass(i)"
                            @click="choose(i)"
                        >
                            <span
                                class="grid size-7 shrink-0 place-items-center rounded-lg bg-secondary text-sm font-bold text-secondary-foreground"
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
                        <template v-if="current.sentence">
                            <JaText
                                :text="current.sentence.sentence_ja"
                                as="p"
                                class="mt-1 text-xl leading-loose"
                            />
                            <JaText
                                :text="current.sentence.translation_vi"
                                as="p"
                                lang="vi"
                                class="font-semibold"
                            />
                        </template>
                        <p v-else-if="current.word" class="mt-1">
                            <b lang="ja" class="font-ja text-lg">{{
                                current.word.kanji ??
                                current.word.hiragana ??
                                current.word.katakana
                            }}</b>
                            <template v-if="current.word.kanji"
                                >({{
                                    current.word.hiragana ??
                                    current.word.katakana
                                }})</template
                            >
                            {{ current.word.romaji }}, nghĩa là
                            <b>{{ current.word.meaning_vi }}</b>
                        </p>
                    </div>
                    <button
                        v-focus
                        type="button"
                        class="inline-flex items-center gap-1 rounded-xl bg-primary px-4 py-2 font-bold text-primary-foreground hover:bg-primary/90"
                        @click="nextItem"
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
                <template v-if="isSpeaking"
                    >Bạn đọc tốt <b class="text-success">{{ remembered }}</b> /
                    {{ total }} {{ items[0]?.word ? 'từ' : 'câu' }}</template
                >
                <template v-else-if="isFlashcard"
                    >Bạn nhớ <b class="text-success">{{ remembered }}</b> /
                    {{ total }} từ</template
                >
                <template v-else
                    >Đúng <b class="text-success">{{ correct }}</b> /
                    {{ total }} câu</template
                >
            </h2>
            <div v-if="toRetry.length > 0" class="mt-4 text-left">
                <p class="text-sm font-bold">
                    {{ isSpeaking ? 'Nên luyện thêm:' : 'Nên xem lại:' }}
                </p>
                <ul class="mt-2 flex flex-wrap gap-2">
                    <li v-for="item in toRetry" :key="item.key">
                        <JaText
                            v-if="item.sentence"
                            :text="item.sentence.sentence_ja"
                            class="inline-block rounded-xl border bg-card px-3 py-1.5 text-lg leading-loose"
                        />
                        <Link
                            v-else-if="item.word"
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
