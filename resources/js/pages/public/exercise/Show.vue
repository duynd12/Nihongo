<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { CircleAlert, RotateCcw, Trophy } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import QuestionCard from '@/components/exercise/QuestionCard.vue';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import { useExerciseRunner } from '@/composables/useExerciseRunner';
import { formatDateTime } from '@/lib/datetime';
import { login, register } from '@/routes';
import type { ExerciseDetail, Seo } from '@/types/content';

const props = defineProps<{
    exercise: ExerciseDetail;
    seo: Seo;
    saves_progress: boolean;
    last_attempt: {
        score: number;
        max_score: number;
        submitted_at: string | null;
    } | null;
}>();

const page = usePage();
const signedIn = computed(() => Boolean(page.props.auth?.user));
const needsLogin = computed(
    () => !props.exercise.is_public_for_guests && !signedIn.value,
);

const runner = useExerciseRunner(props.exercise, props.saves_progress);
const {
    states,
    busy,
    error,
    finished,
    score,
    isQuiz,
    answeredCount,
    allAnswered,
} = runner;
// Re-mounts the question cards so inputs clear when starting over.
const round = ref(0);

const total = props.exercise.questions.length;
const percent = computed(() =>
    score.value && score.value.max > 0
        ? Math.round((score.value.score / score.value.max) * 100)
        : 0,
);

async function restart(): Promise<void> {
    runner.reset();
    round.value++;
    await nextTick();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <header class="-mx-4 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8">
            <p class="flex flex-wrap gap-2 text-sm font-semibold text-primary">
                <Link :href="exercise.level.url" class="hover:underline">{{
                    exercise.level.code
                }}</Link>
                <template v-if="exercise.lesson">
                    <span aria-hidden="true">·</span>
                    <Link :href="exercise.lesson.url" class="hover:underline"
                        >Bài {{ exercise.lesson.number }}</Link
                    >
                </template>
                <template v-if="exercise.grammar">
                    <span aria-hidden="true">·</span>
                    <Link :href="exercise.grammar.url" class="hover:underline">
                        <JaText :text="exercise.grammar.structure_ja" />
                    </Link>
                </template>
            </p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight">
                {{ exercise.title_vi }}
            </h1>
            <p
                v-if="exercise.description_vi"
                class="mt-2 text-muted-foreground"
            >
                {{ exercise.description_vi }}
            </p>
            <p class="mt-4 flex flex-wrap gap-2 text-sm">
                <span
                    class="rounded-full bg-primary px-3 py-1 font-semibold text-primary-foreground"
                    >{{ exercise.kind_label }}</span
                >
                <span class="rounded-full bg-card px-3 py-1 font-semibold"
                    ><b>{{ total }}</b> câu hỏi</span
                >
                <span
                    class="rounded-full bg-card px-3 py-1 text-muted-foreground"
                    >{{
                        isQuiz
                            ? 'Kết quả hiện khi nộp bài'
                            : 'Biết đúng sai ngay sau mỗi câu'
                    }}</span
                >
            </p>
        </header>

        <p
            v-if="!saves_progress && !needsLogin"
            class="mt-6 rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-4 text-sm"
        >
            Bạn đang làm thử. <b>Kết quả sẽ không được lưu.</b>{{ ' ' }}
            <Link :href="login()" class="font-bold text-primary hover:underline"
                >Đăng nhập</Link
            >
            hoặc
            <Link
                :href="register()"
                class="font-bold text-primary hover:underline"
                >tạo tài khoản</Link
            >
            để lưu tiến độ.
        </p>
        <p
            v-else-if="last_attempt"
            class="mt-6 rounded-xl bg-secondary/40 p-4 text-sm"
        >
            Lần làm trước:
            <b class="text-primary"
                >{{ last_attempt.score }}/{{ last_attempt.max_score }}</b
            >
            <span
                v-if="last_attempt.submitted_at"
                class="text-muted-foreground"
            >
                · {{ formatDateTime(last_attempt.submitted_at) }}</span
            >
        </p>

        <div
            v-if="needsLogin"
            class="mt-8 rounded-2xl border bg-card p-8 text-center shadow-sm"
        >
            <p class="text-lg font-bold">Bài này dành cho thành viên.</p>
            <p class="mt-1 text-muted-foreground">
                Đăng nhập miễn phí để làm bài và lưu kết quả.
            </p>
            <div class="mt-4 flex justify-center gap-2">
                <Link
                    :href="login()"
                    class="rounded-xl bg-primary px-5 py-2 font-semibold text-primary-foreground"
                    >Đăng nhập</Link
                >
                <Link
                    :href="register()"
                    class="rounded-xl border px-5 py-2 font-semibold hover:border-primary"
                    >Tạo tài khoản</Link
                >
            </div>
        </div>

        <template v-else>
            <div
                class="z-10 -mx-4 mt-6 bg-background/95 px-4 py-3 backdrop-blur md:sticky md:top-[59px]"
            >
                <div
                    class="flex items-center justify-between text-sm font-semibold"
                >
                    <span
                        >Đã làm
                        <b class="text-primary">{{ answeredCount }}</b> /
                        {{ total }}</span
                    >
                    <span v-if="score" class="text-primary"
                        >Điểm: {{ score.score }}/{{ score.max }}</span
                    >
                </div>
                <div
                    class="mt-2 h-2 overflow-hidden rounded-full bg-secondary"
                    role="progressbar"
                    :aria-valuenow="answeredCount"
                    aria-valuemin="0"
                    :aria-valuemax="total"
                    aria-label="Tiến độ làm bài"
                >
                    <div
                        class="h-full rounded-full bg-primary transition-all"
                        :style="{ width: `${(answeredCount / total) * 100}%` }"
                    />
                </div>
            </div>

            <p
                v-if="error"
                role="alert"
                class="mt-4 flex items-center gap-2 rounded-xl bg-destructive/10 p-3 text-sm font-semibold text-destructive"
            >
                <CircleAlert class="size-4 shrink-0" aria-hidden="true" />
                {{ error }}
            </p>

            <ol :key="round" class="mt-4 grid gap-5">
                <li v-for="question in exercise.questions" :key="question.id">
                    <QuestionCard
                        :question="question"
                        :response="states[question.id].response"
                        :result="states[question.id].result"
                        :pending="states[question.id].pending"
                        :busy="busy"
                        @answer="
                            (response) => runner.submit(question.id, response)
                        "
                    />
                </li>
            </ol>

            <section
                v-if="finished && score"
                class="mt-8 rounded-2xl border-2 border-primary bg-primary/5 p-6 text-center"
                aria-live="polite"
            >
                <Trophy
                    class="mx-auto size-10 text-highlight"
                    aria-hidden="true"
                />
                <p class="mt-2 text-3xl font-bold text-primary">
                    {{ score.score }}/{{ score.max }}
                </p>
                <p class="mt-1 font-semibold">
                    {{
                        percent >= 80
                            ? 'Rất tốt! Bạn đã nắm chắc phần này.'
                            : percent >= 50
                              ? 'Khá ổn. Xem lại giải thích của các câu sai nhé.'
                              : 'Hãy ôn lại ngữ pháp rồi làm lại.'
                    }}
                </p>
                <p
                    v-if="saves_progress"
                    class="mt-1 text-sm text-muted-foreground"
                >
                    Kết quả đã được lưu vào tài khoản của bạn.
                </p>
            </section>

            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <button
                    v-if="!finished"
                    type="button"
                    class="rounded-xl bg-primary px-6 py-3 font-bold text-primary-foreground disabled:opacity-50"
                    :disabled="
                        busy || answeredCount === 0 || (isQuiz && !allAnswered)
                    "
                    @click="runner.finish()"
                >
                    {{ isQuiz ? 'Nộp bài' : 'Xem kết quả' }}
                </button>
                <p
                    v-if="!finished && isQuiz && !allAnswered"
                    class="w-full text-center text-sm text-muted-foreground"
                >
                    Trả lời đủ <b>{{ total }}</b> câu để nộp bài.
                </p>
                <button
                    v-if="finished"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border-2 border-primary px-6 py-3 font-bold text-primary hover:bg-primary/5"
                    @click="restart"
                >
                    <RotateCcw class="size-4" aria-hidden="true" /> Làm lại
                </button>
            </div>
        </template>
    </article>
</template>
