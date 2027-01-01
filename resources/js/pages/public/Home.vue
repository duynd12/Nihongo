<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    ArrowDown,
    ArrowRight,
    Network,
    PencilLine,
    Repeat,
} from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import { index as grammarIndex } from '@/routes/grammar';
import type { LevelSummary, Seo } from '@/types/content';

defineProps<{ levels: LevelSummary[]; seo: Seo }>();

const features = [
    {
        icon: Network,
        tint: 'bg-primary/10 text-primary',
        title: 'Hiểu bằng sơ đồ',
        text: 'Mỗi mẫu câu được vẽ thành sơ đồ: ai làm, ai nhận, trợ từ nào nối các thành phần.',
    },
    {
        icon: PencilLine,
        tint: 'bg-highlight/10 text-highlight',
        title: 'Giải thích từ con số 0',
        text: 'Viết bằng tiếng Việt cho người mới bắt đầu: nghĩa, cách tạo câu, lỗi hay gặp.',
    },
    {
        icon: Repeat,
        tint: 'bg-success/10 text-success',
        title: 'Ôn tập đúng lúc',
        text: 'Từ vựng được nhắc lại theo lịch ôn tập ngắt quãng để nhớ lâu hơn.',
    },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <section
        class="-mx-4 grid items-center gap-10 rounded-3xl bg-secondary/50 px-6 py-10 md:grid-cols-[1.15fr_1fr] md:px-10 md:py-14"
    >
        <div>
            <p
                class="inline-flex items-center gap-2 rounded-full bg-card px-3 py-1 text-sm font-semibold text-primary shadow-sm"
            >
                <span class="size-1.5 rounded-full bg-highlight" />
                Học tiếng Nhật cho người Việt
            </p>
            <h1
                class="mt-4 text-3xl leading-tight font-bold tracking-tight md:text-5xl"
            >
                Hiểu ngữ pháp tiếng Nhật
                <span class="text-primary">bằng hình ảnh</span>, không phải học
                thuộc công thức.
            </h1>
            <p class="mt-5 max-w-xl text-lg text-muted-foreground">
                Mỗi mẫu câu được vẽ thành sơ đồ:
                <strong class="key">ai làm</strong>,
                <strong class="key">ai được giúp</strong> và
                <strong class="key">vì sao lại dùng trợ từ đó</strong>. Giải
                thích bằng tiếng Việt, dành cho người bắt đầu từ con số 0.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <Link
                    v-if="levels.length > 0"
                    :href="levels[0].url"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                >
                    Bắt đầu với {{ levels[0].code }}
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>
                <Link
                    :href="grammarIndex()"
                    class="inline-flex items-center rounded-lg border bg-card px-5 py-2.5 font-semibold hover:bg-accent"
                >
                    Xem danh sách ngữ pháp
                </Link>
            </div>
        </div>

        <!-- Decorative preview of an ACTION_FLOW diagram (the real ones are on grammar pages). -->
        <figure
            class="rounded-2xl border bg-card p-5 shadow-lg shadow-primary/5"
            aria-hidden="true"
        >
            <p class="text-sm font-bold tracking-wider text-primary uppercase">
                Hướng của hành động
            </p>
            <JaText
                text="{私|わたし}は{友達|ともだち}に{日本語|にほんご}を{教|おし}えてあげます。"
                as="p"
                class="mt-2 text-xl leading-loose font-medium"
            />
            <div class="mt-4 space-y-2">
                <div
                    class="rounded-xl border-2 border-sky-300 bg-sky-50 px-4 py-2.5 text-sky-900 dark:border-sky-700 dark:bg-sky-950 dark:text-sky-100"
                >
                    <span class="text-sm font-semibold">Người làm · は</span>
                    <JaText
                        text="{私|わたし}"
                        as="p"
                        class="text-lg font-bold"
                    />
                </div>
                <div
                    class="flex items-center gap-2 pl-4 text-sm font-semibold text-primary"
                >
                    <ArrowDown class="size-5" />
                    あげます · lợi ích đi sang người nhận
                </div>
                <div
                    class="rounded-xl border-2 border-amber-300 bg-amber-50 px-4 py-2.5 text-amber-900 dark:border-amber-700 dark:bg-amber-950 dark:text-amber-100"
                >
                    <span class="text-sm font-semibold">Người nhận · に</span>
                    <JaText
                        text="{友達|ともだち}"
                        as="p"
                        class="text-lg font-bold"
                    />
                </div>
            </div>
        </figure>
    </section>

    <section aria-labelledby="features" class="py-12">
        <h2 id="features" class="text-center text-2xl font-bold">
            Học theo cách <span class="text-primary">dễ hiểu</span> nhất
        </h2>
        <ul class="mt-8 grid gap-5 md:grid-cols-3">
            <li
                v-for="feature in features"
                :key="feature.title"
                class="rounded-2xl border bg-card p-6 shadow-sm"
            >
                <span
                    :class="[
                        'grid size-11 place-items-center rounded-xl',
                        feature.tint,
                    ]"
                >
                    <component
                        :is="feature.icon"
                        class="size-5"
                        aria-hidden="true"
                    />
                </span>
                <h3 class="mt-4 text-lg font-bold">{{ feature.title }}</h3>
                <p class="mt-1.5 text-muted-foreground">
                    {{ feature.text }}
                </p>
            </li>
        </ul>
    </section>

    <section aria-labelledby="levels" class="pb-4">
        <h2 id="levels" class="text-2xl font-bold">Chọn trình độ</h2>
        <p v-if="levels.length === 0" class="mt-3 text-muted-foreground">
            Nội dung đang được biên soạn và sẽ sớm ra mắt.
        </p>
        <ul v-else class="mt-5 grid gap-5 sm:grid-cols-2">
            <li v-for="level in levels" :key="level.slug">
                <Link
                    :href="level.url"
                    class="group flex h-full gap-5 rounded-2xl border bg-card p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-primary hover:shadow-md"
                >
                    <span
                        class="grid size-16 shrink-0 place-items-center rounded-2xl bg-primary text-2xl font-extrabold text-primary-foreground"
                        >{{ level.code }}</span
                    >
                    <span class="min-w-0">
                        <span
                            class="block text-lg font-bold group-hover:text-primary"
                            >{{ level.title_vi }}</span
                        >
                        <span
                            v-if="level.description_vi"
                            class="mt-1 block text-sm text-muted-foreground"
                            >{{ level.description_vi }}</span
                        >
                        <span class="mt-3 flex flex-wrap gap-2 text-sm">
                            <span
                                class="rounded-full bg-secondary px-2.5 py-1 font-semibold text-secondary-foreground"
                                ><b>{{ level.lessons_count ?? 0 }}</b> bài</span
                            >
                            <span
                                class="rounded-full bg-secondary px-2.5 py-1 font-semibold text-secondary-foreground"
                                ><b>{{ level.grammar_points_count ?? 0 }}</b>
                                mẫu ngữ pháp</span
                            >
                            <span
                                class="rounded-full bg-secondary px-2.5 py-1 font-semibold text-secondary-foreground"
                                ><b>{{ level.vocabulary_count ?? 0 }}</b> từ
                                vựng</span
                            >
                        </span>
                    </span>
                </Link>
            </li>
        </ul>
    </section>
</template>
