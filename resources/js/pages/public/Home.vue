<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Network, PencilLine, Repeat } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import { index as grammarIndex } from '@/routes/grammar';
import type { LevelSummary, Seo } from '@/types/content';

defineProps<{ levels: LevelSummary[]; seo: Seo }>();

const features = [
    {
        icon: Network,
        title: 'Hiểu bằng sơ đồ',
        text: 'Mỗi mẫu câu được vẽ thành sơ đồ: ai làm, ai nhận, trợ từ nào nối các thành phần.',
    },
    {
        icon: PencilLine,
        title: 'Giải thích từ con số 0',
        text: 'Viết bằng tiếng Việt cho người mới bắt đầu: nghĩa, cách tạo câu, lỗi hay gặp.',
    },
    {
        icon: Repeat,
        title: 'Ôn tập đúng lúc',
        text: 'Từ vựng được nhắc lại theo lịch ôn tập ngắt quãng để nhớ lâu hơn.',
    },
];
</script>

<template>
    <SeoHead :seo="seo" />

    <section class="py-8 md:py-14">
        <p class="text-sm font-medium text-primary">
            Học tiếng Nhật cho người Việt
        </p>
        <h1
            class="mt-2 max-w-2xl text-3xl font-semibold tracking-tight md:text-4xl"
        >
            Hiểu ngữ pháp tiếng Nhật bằng hình ảnh, không phải học thuộc công
            thức.
        </h1>
        <p class="mt-4 max-w-2xl text-muted-foreground">
            Ví dụ:
            <JaText
                text="{私|わたし}は{友達|ともだち}に{日本語|にほんご}を{教|おし}えてあげます。"
                class="text-lg text-foreground"
            />
            : ai dạy, ai được giúp, và vì sao lại là に? Nihongo Visual vẽ ra
            cho bạn thấy.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <Link
                v-if="levels.length > 0"
                :href="levels[0].url"
                class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
            >
                Bắt đầu với {{ levels[0].code }}
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
            <Link
                :href="grammarIndex()"
                class="inline-flex items-center rounded-md border px-4 py-2 text-sm font-medium hover:bg-accent"
            >
                Xem danh sách ngữ pháp
            </Link>
        </div>
    </section>

    <section aria-labelledby="features" class="border-t py-8">
        <h2 id="features" class="sr-only">Cách học</h2>
        <ul class="grid gap-6 md:grid-cols-3">
            <li v-for="feature in features" :key="feature.title">
                <component
                    :is="feature.icon"
                    class="size-5 text-primary"
                    aria-hidden="true"
                />
                <h3 class="mt-2 font-medium">{{ feature.title }}</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    {{ feature.text }}
                </p>
            </li>
        </ul>
    </section>

    <section aria-labelledby="levels" class="border-t py-8">
        <h2 id="levels" class="text-xl font-semibold">Trình độ</h2>
        <p
            v-if="levels.length === 0"
            class="mt-3 text-sm text-muted-foreground"
        >
            Nội dung đang được biên soạn và sẽ sớm ra mắt.
        </p>
        <ul v-else class="mt-4 grid gap-4 sm:grid-cols-2">
            <li v-for="level in levels" :key="level.slug">
                <Link
                    :href="level.url"
                    class="block h-full rounded-lg border p-5 transition-colors hover:border-primary"
                >
                    <span class="text-2xl font-semibold">{{ level.code }}</span>
                    <span class="mt-1 block font-medium">{{
                        level.title_vi
                    }}</span>
                    <span
                        v-if="level.description_vi"
                        class="mt-2 block text-sm text-muted-foreground"
                        >{{ level.description_vi }}</span
                    >
                    <span class="mt-3 block text-xs text-muted-foreground">
                        {{ level.lessons_count ?? 0 }} bài ·
                        {{ level.grammar_points_count ?? 0 }} mẫu ngữ pháp ·
                        {{ level.vocabulary_count ?? 0 }} từ vựng
                    </span>
                </Link>
            </li>
        </ul>
    </section>
</template>
