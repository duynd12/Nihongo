<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { CircleCheckBig, CircleDashed, Flame, PlayCircle } from '@lucide/vue';
import { computed } from 'vue';
import SeoHead from '@/components/public/SeoHead.vue';
import ActivityHeatmap from '@/components/progress/ActivityHeatmap.vue';
import AttemptList from '@/components/progress/AttemptList.vue';
import WeakTopics from '@/components/progress/WeakTopics.vue';
import type { Seo } from '@/types/content';
import type {
    ActivityDay,
    AttemptSummary,
    DeckSummary,
    GrammarProgress,
    LessonProgressLink,
    StreakInfo,
} from '@/types/progress';

type LessonRow = LessonProgressLink & {
    status: 'not_started' | 'in_progress' | 'completed';
    words: { total: number; in_deck: number; mastered: number };
};

const props = defineProps<{
    streak: StreakInfo;
    heatmap: ActivityDay[];
    deck: DeckSummary;
    lessons: LessonRow[];
    grammar: GrammarProgress[];
    attempts: AttemptSummary[];
    seo: Seo;
}>();

const completed = computed(
    () => props.lessons.filter((l) => l.status === 'completed').length,
);

const statusLabel = {
    completed: 'Đã học xong',
    in_progress: 'Đang học',
    not_started: 'Chưa học',
} as const;
</script>

<template>
    <SeoHead :seo="seo" />

    <header>
        <h1 class="text-3xl font-bold">Tiến độ học</h1>
        <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-2xl bg-highlight/10 p-4">
                <dt class="text-sm font-semibold text-highlight">
                    Chuỗi ngày học
                </dt>
                <dd class="mt-1 flex items-center gap-1 text-3xl font-bold">
                    <Flame class="size-6 text-highlight" aria-hidden="true" />
                    {{ streak.current }}
                </dd>
                <dd class="text-xs text-muted-foreground">
                    Kỷ lục <b>{{ streak.longest }}</b> ngày
                </dd>
            </div>
            <div class="rounded-2xl bg-primary/10 p-4">
                <dt class="text-sm font-semibold text-primary">
                    Bài đã học xong
                </dt>
                <dd class="mt-1 text-3xl font-bold text-primary">
                    {{ completed
                    }}<span class="text-lg text-muted-foreground"
                        >/{{ lessons.length }}</span
                    >
                </dd>
            </div>
            <div class="rounded-2xl bg-success/10 p-4">
                <dt class="text-sm font-semibold text-success">Từ đã thuộc</dt>
                <dd class="mt-1 text-3xl font-bold text-success">
                    {{ deck.mastered
                    }}<span class="text-lg text-muted-foreground"
                        >/{{ deck.words }}</span
                    >
                </dd>
            </div>
            <div class="rounded-2xl bg-accent p-4">
                <dt class="text-sm font-semibold text-primary">
                    Ngữ pháp đã xem
                </dt>
                <dd class="mt-1 text-3xl font-bold">
                    {{ grammar.filter((g) => g.views > 0).length }}
                </dd>
            </div>
        </dl>
    </header>

    <section class="mt-8 rounded-2xl border bg-card p-5 shadow-sm">
        <h2 class="text-lg font-bold">12 tuần gần đây</h2>
        <ActivityHeatmap :days="heatmap" class="mt-3" />
    </section>

    <section class="mt-8" aria-labelledby="progress-lessons">
        <h2 id="progress-lessons" class="text-2xl font-bold">Bài học</h2>
        <ul class="mt-4 grid gap-3 sm:grid-cols-2">
            <li v-for="l in lessons" :key="l.url">
                <Link
                    :href="l.url"
                    class="flex h-full items-center gap-3 rounded-2xl border-2 bg-card p-4 transition hover:border-primary"
                    :class="
                        l.status === 'completed'
                            ? 'border-success/30'
                            : l.status === 'in_progress'
                              ? 'border-primary/30'
                              : 'border-border'
                    "
                >
                    <CircleCheckBig
                        v-if="l.status === 'completed'"
                        class="size-6 shrink-0 text-success"
                        aria-hidden="true"
                    />
                    <PlayCircle
                        v-else-if="l.status === 'in_progress'"
                        class="size-6 shrink-0 text-primary"
                        aria-hidden="true"
                    />
                    <CircleDashed
                        v-else
                        class="size-6 shrink-0 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <span class="min-w-0 flex-1">
                        <span class="block font-bold"
                            >{{ l.level_code }} · Bài {{ l.number }}:
                            {{ l.title_vi }}</span
                        >
                        <span class="block text-xs text-muted-foreground">
                            <b
                                :class="
                                    l.status === 'completed'
                                        ? 'text-success'
                                        : l.status === 'in_progress'
                                          ? 'text-primary'
                                          : ''
                                "
                                >{{ statusLabel[l.status] }}</b
                            >
                            <template v-if="l.words.total > 0">
                                · {{ l.words.in_deck }}/{{ l.words.total }} từ
                                đang ôn ·
                                <b class="text-success">{{
                                    l.words.mastered
                                }}</b>
                                đã thuộc
                            </template>
                        </span>
                        <span
                            v-if="l.words.total > 0"
                            class="mt-2 block h-1.5 overflow-hidden rounded-full bg-muted"
                            aria-hidden="true"
                        >
                            <span
                                class="block h-full rounded-full bg-success"
                                :style="{
                                    width: `${(l.words.mastered * 100) / l.words.total}%`,
                                }"
                            />
                        </span>
                    </span>
                </Link>
            </li>
        </ul>
    </section>

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <section class="rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Ngữ pháp</h2>
            <p class="text-xs text-muted-foreground">
                Mẫu <b class="text-destructive">dưới 70%</b> (từ 3 câu trả lời
                trở lên) được xếp lên đầu.
            </p>
            <WeakTopics
                v-if="grammar.length > 0"
                :items="grammar"
                class="mt-2"
            />
            <p v-else class="mt-3 text-sm text-muted-foreground">
                Bạn chưa xem mẫu ngữ pháp nào.
            </p>
        </section>
        <section class="rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Lịch sử bài tập</h2>
            <AttemptList
                v-if="attempts.length > 0"
                :items="attempts"
                class="mt-2"
            />
            <p v-else class="mt-3 text-sm text-muted-foreground">
                Bạn chưa nộp bài tập nào.
            </p>
        </section>
    </div>
</template>
