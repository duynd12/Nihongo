<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    Flame,
    GraduationCap,
    Repeat,
    Target,
    Trophy,
} from '@lucide/vue';
import { computed } from 'vue';
import AttemptList from '@/components/progress/AttemptList.vue';
import WeakTopics from '@/components/progress/WeakTopics.vue';
import { shortDate, weekdayLabel } from '@/lib/progress';
import { dashboard } from '@/routes';
import type {
    ActivityDay,
    AttemptSummary,
    DeckSummary,
    GrammarProgress,
    LessonProgressLink,
    StreakInfo,
} from '@/types/progress';
import type { ReviewCounts } from '@/types/srs';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Góc học tập', href: dashboard() }],
    },
});

const props = defineProps<{
    streak: StreakInfo;
    today: {
        reviews: number;
        answers: number;
        lessons_completed: number;
        grammar_views: number;
    };
    week: ActivityDay[];
    due: ReviewCounts;
    deck: DeckSummary;
    continue_lesson:
        | (LessonProgressLink & { status: 'in_progress' | 'next' | 'start' })
        | null;
    weak_topics: GrammarProgress[];
    recent_attempts: AttemptSummary[];
    review_url: string;
    progress_url: string;
}>();

const name = computed(
    () => (usePage().props.auth as { user: { name: string } }).user.name,
);

const continueLabel = {
    in_progress: 'Học tiếp',
    next: 'Bài tiếp theo',
    start: 'Bắt đầu học',
} as const;
</script>

<template>
    <Head title="Góc học tập" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 md:p-6">
        <!-- Streak hero -->
        <section
            class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary to-primary/80 p-6 text-primary-foreground shadow-sm md:p-8"
        >
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <p class="text-sm font-semibold opacity-80">
                        Chào {{ name }}!
                    </p>
                    <h1 class="mt-1 text-2xl font-bold md:text-3xl">
                        <template v-if="streak.current > 0">
                            Chuỗi
                            <b class="text-highlight-soft dark:text-highlight"
                                >{{ streak.current }} ngày</b
                            >
                            học liên tiếp
                        </template>
                        <template v-else
                            >Bắt đầu chuỗi ngày học hôm nay</template
                        >
                    </h1>
                    <p class="mt-2 text-sm opacity-90">
                        <template v-if="streak.active_today"
                            >Hôm nay bạn đã học rồi. <b>Giỏi lắm!</b></template
                        >
                        <template v-else-if="streak.current > 0"
                            >Học một chút hôm nay để <b>giữ chuỗi</b>.</template
                        >
                        <template v-else
                            >Chỉ cần ôn vài từ hoặc làm một bài tập.</template
                        >
                        Kỷ lục: <b>{{ streak.longest }} ngày</b>.
                    </p>
                </div>
                <ol class="flex gap-2" aria-label="7 ngày gần đây">
                    <li
                        v-for="d in week"
                        :key="d.date"
                        class="flex flex-col items-center gap-1 text-xs"
                        :title="`${shortDate(d.date)}: ${d.total} hoạt động`"
                    >
                        <span
                            class="flex size-9 items-center justify-center rounded-full border-2"
                            :class="[
                                d.total > 0
                                    ? 'border-highlight bg-highlight text-white'
                                    : 'border-primary-foreground/30',
                                d.today
                                    ? 'ring-2 ring-primary-foreground/70 ring-offset-2 ring-offset-primary'
                                    : '',
                            ]"
                        >
                            <Flame
                                v-if="d.total > 0"
                                class="size-4"
                                aria-hidden="true"
                            />
                        </span>
                        <span :class="d.today ? 'font-bold' : 'opacity-80'">{{
                            d.today ? 'Nay' : weekdayLabel(d.weekday)
                        }}</span>
                        <span class="sr-only">{{
                            d.total > 0 ? 'đã học' : 'chưa học'
                        }}</span>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Next steps -->
        <div class="grid gap-4 md:grid-cols-3">
            <Link
                :href="review_url"
                class="group flex flex-col rounded-2xl border-2 border-destructive/20 bg-destructive/5 p-5 transition hover:border-destructive/50"
            >
                <span
                    class="flex items-center gap-2 text-sm font-semibold text-destructive"
                >
                    <Repeat class="size-4" aria-hidden="true" /> Cần ôn hôm nay
                </span>
                <b class="mt-2 text-4xl text-destructive">{{ due.total }}</b>
                <span class="mt-1 text-sm text-muted-foreground"
                    ><b>{{ due.new }}</b> mới · <b>{{ due.learning }}</b> đang
                    học · <b>{{ due.review }}</b> cần ôn</span
                >
                <span
                    class="mt-auto flex items-center gap-1 pt-3 text-sm font-bold text-destructive"
                    >{{ due.total > 0 ? 'Ôn ngay' : 'Mở trang ôn tập' }}
                    <ArrowRight
                        class="size-4 transition group-hover:translate-x-0.5"
                        aria-hidden="true"
                /></span>
            </Link>

            <div
                class="flex flex-col rounded-2xl border-2 border-success/20 bg-success/5 p-5"
            >
                <span
                    class="flex items-center gap-2 text-sm font-semibold text-success"
                >
                    <Trophy class="size-4" aria-hidden="true" /> Từ đã thuộc
                </span>
                <b class="mt-2 text-4xl text-success">{{ deck.mastered }}</b>
                <span class="mt-1 text-sm text-muted-foreground"
                    >trên <b>{{ deck.words }}</b> từ trong lịch ôn</span
                >
                <span class="mt-auto pt-3 text-xs text-muted-foreground"
                    >Thuộc = nhớ được sau ít nhất <b>21 ngày</b>.</span
                >
            </div>

            <component
                :is="continue_lesson ? Link : 'div'"
                :href="continue_lesson?.url"
                class="group flex flex-col rounded-2xl border-2 border-primary/20 bg-primary/5 p-5 transition hover:border-primary/50"
            >
                <span
                    class="flex items-center gap-2 text-sm font-semibold text-primary"
                >
                    <BookOpen class="size-4" aria-hidden="true" />
                    {{
                        continue_lesson
                            ? continueLabel[continue_lesson.status]
                            : 'Bài học'
                    }}
                </span>
                <template v-if="continue_lesson">
                    <b class="mt-2 text-2xl text-primary"
                        >Bài {{ continue_lesson.number }}</b
                    >
                    <span class="mt-1 text-sm font-semibold">{{
                        continue_lesson.title_vi
                    }}</span>
                    <span
                        class="mt-auto flex items-center gap-1 pt-3 text-sm font-bold text-primary"
                        >Vào bài {{ continue_lesson.level_code }}
                        <ArrowRight
                            class="size-4 transition group-hover:translate-x-0.5"
                            aria-hidden="true"
                    /></span>
                </template>
                <p v-else class="mt-2 text-sm text-muted-foreground">
                    Bạn đã <b class="text-success">học xong mọi bài</b> hiện có.
                </p>
            </component>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <section class="rounded-2xl border bg-card p-5 shadow-sm">
                <h2 class="flex items-center gap-2 text-lg font-bold">
                    <Target
                        class="size-5 text-destructive"
                        aria-hidden="true"
                    />
                    Chủ đề cần luyện thêm
                </h2>
                <WeakTopics
                    v-if="weak_topics.length > 0"
                    :items="weak_topics"
                    class="mt-2"
                />
                <p v-else class="mt-3 text-sm text-muted-foreground">
                    Chưa có chủ đề yếu. Làm thêm <b>bài tập</b> để mình biết bạn
                    cần luyện mẫu ngữ pháp nào.
                </p>
            </section>

            <section class="rounded-2xl border bg-card p-5 shadow-sm">
                <h2 class="flex items-center gap-2 text-lg font-bold">
                    <GraduationCap
                        class="size-5 text-primary"
                        aria-hidden="true"
                    />
                    Bài tập gần đây
                </h2>
                <AttemptList
                    v-if="recent_attempts.length > 0"
                    :items="recent_attempts"
                    class="mt-2"
                />
                <p v-else class="mt-3 text-sm text-muted-foreground">
                    Bạn chưa nộp bài tập nào.
                </p>
            </section>
        </div>

        <p class="text-sm text-muted-foreground">
            Hôm nay: <b class="text-foreground">{{ today.reviews }}</b> thẻ đã
            ôn · <b class="text-foreground">{{ today.answers }}</b> câu trả lời
            · <b class="text-foreground">{{ today.grammar_views }}</b> lượt xem
            ngữ pháp.
            <Link
                :href="progress_url"
                class="font-bold text-primary underline-offset-4 hover:underline"
                >Xem toàn bộ tiến độ →</Link
            >
        </p>
    </div>
</template>
