<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Languages } from '@lucide/vue';
import { computed } from 'vue';
import { useFurigana } from '@/composables/useFurigana';
import { dashboard, home, login, register } from '@/routes';
import { index as grammarIndex } from '@/routes/grammar';
import { index as kanjiIndex } from '@/routes/kanji';
import { index as progressIndex } from '@/routes/progress';
import { index as reviewIndex } from '@/routes/review';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import type { Seo } from '@/types/content';

const page = usePage<{
    seo?: Seo;
    preview?: { label: string; edit_url: string };
}>();
// Set only on admin draft previews (noindex): a banner so nobody mistakes a draft for the live page.
const preview = computed(() => page.props.preview ?? null);
const breadcrumbs = computed(() => page.props.seo?.breadcrumbs ?? []);
const user = computed(() => page.props.auth.user);
/** Level of the current page (level, lesson, grammar, word, kanji…), which colours the page. */
const levelSlug = computed(() => {
    const props = page.props as Record<string, unknown>;
    const owners = [
        props,
        props.grammar,
        props.word,
        props.kanji,
        props.comparison,
        props.exercise,
        props.lesson,
    ] as ({ level?: { code?: string } | null; level_code?: string } | null)[];
    const owner = owners.find((o) => o?.level?.code ?? o?.level_code);

    return (owner?.level?.code ?? owner?.level_code)?.toLowerCase();
});
/** List links stay in the level being studied; N5 is the default list and needs no query. */
const listOptions = computed(() =>
    levelSlug.value && levelSlug.value !== 'n5'
        ? { query: { level: levelSlug.value } }
        : undefined,
);
const currentPath = computed(() => page.url.split('?')[0]);
// Card-grid pages use a wider container; reading pages stay narrow.
const containerWidth = computed(() => {
    if (page.component === 'public/Level') {
        return 'max-w-[90rem]';
    }

    // One reading column: header, breadcrumbs and text share the same left edge.
    if (page.component === 'public/grammar/Show') {
        return 'max-w-[56rem]';
    }

    return page.component.startsWith('public/grammar/')
        ? 'max-w-6xl'
        : 'max-w-5xl';
});

const { visible: furiganaVisible, toggle: toggleFurigana } = useFurigana();

const canReview = computed(() =>
    (page.props.auth.permissions ?? []).includes('progress.track'),
);
const nav = computed(() => [
    { label: 'Ngữ pháp', href: grammarIndex(listOptions.value).url },
    { label: 'Từ vựng', href: vocabularyIndex(listOptions.value).url },
    { label: 'Kanji', href: kanjiIndex(listOptions.value).url },
    ...(canReview.value
        ? [
              { label: 'Ôn tập', href: reviewIndex().url },
              { label: 'Tiến độ', href: progressIndex().url },
          ]
        : []),
]);

const isActive = (href: string) => {
    const path = new URL(href, 'http://x').pathname;

    return (
        currentPath.value === path || currentPath.value.startsWith(`${path}/`)
    );
};
</script>

<template>
    <div
        :data-level="levelSlug"
        class="learn flex min-h-screen flex-col bg-background text-foreground"
    >
        <a
            href="#main"
            class="sr-only rounded-md bg-primary px-3 py-2 text-primary-foreground focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50"
            >Bỏ qua điều hướng</a
        >

        <div
            v-if="preview"
            role="status"
            class="sticky top-0 z-50 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-highlight px-4 py-2 text-center text-sm font-semibold text-white"
        >
            <span
                >Đang xem trước: <b>{{ preview.label }}</b>. Người học chưa thấy
                bản này.</span
            >
            <Link :href="preview.edit_url" class="underline underline-offset-4"
                >Quay lại trình soạn</Link
            >
        </div>
        <header class="sticky top-0 z-40 border-b bg-background">
            <div
                class="mx-auto flex flex-wrap items-center gap-x-3 gap-y-2 px-4 py-3 sm:gap-x-6"
                :class="containerWidth"
            >
                <Link
                    :href="home()"
                    class="flex items-center gap-2 text-sm font-bold tracking-tight sm:gap-2.5 sm:text-base"
                >
                    <span
                        class="grid size-7 place-items-center rounded-lg bg-primary font-ja text-sm text-primary-foreground shadow-sm sm:size-8 sm:text-base"
                        aria-hidden="true"
                        >日</span
                    >
                    <span
                        >Nihongo <span class="text-primary">Visual</span></span
                    >
                </Link>

                <nav
                    aria-label="Chính"
                    class="order-last flex w-full items-center gap-1 text-sm sm:order-none sm:w-auto"
                >
                    <Link
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        class="rounded-md px-3 py-1.5 font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground aria-[current=page]:bg-secondary aria-[current=page]:font-semibold aria-[current=page]:text-secondary-foreground"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="ml-auto flex items-center gap-1.5 text-sm sm:gap-2">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-md border bg-card px-2.5 py-1.5 font-medium hover:bg-accent aria-pressed:border-primary/40 aria-pressed:text-primary"
                        :aria-pressed="furiganaVisible"
                        @click="toggleFurigana"
                    >
                        <Languages class="size-4" aria-hidden="true" />
                        <span class="sr-only sm:not-sr-only">{{
                            furiganaVisible ? 'Ẩn furigana' : 'Hiện furigana'
                        }}</span>
                    </button>
                    <Link
                        v-if="user"
                        :href="dashboard()"
                        class="rounded-md bg-primary px-3 py-1.5 font-semibold text-primary-foreground hover:bg-primary/90"
                        >Góc học tập</Link
                    >
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md px-2 py-1.5 font-medium hover:bg-accent sm:px-3"
                            >Đăng nhập</Link
                        >
                        <Link
                            :href="register()"
                            class="rounded-md bg-primary px-2.5 py-1.5 font-semibold text-primary-foreground shadow-sm hover:bg-primary/90 sm:px-3"
                            >Đăng ký<span class="hidden sm:inline">
                                miễn phí</span
                            ></Link
                        >
                    </template>
                </div>
            </div>
        </header>

        <nav
            v-if="breadcrumbs.length > 1"
            aria-label="Breadcrumb"
            class="mx-auto w-full px-4 pt-4 text-sm text-muted-foreground"
            :class="containerWidth"
        >
            <ol class="flex flex-wrap items-center gap-1.5">
                <li
                    v-for="(crumb, index) in breadcrumbs"
                    :key="crumb.url"
                    class="flex items-center gap-1.5"
                >
                    <span v-if="index > 0" aria-hidden="true">/</span>
                    <span
                        v-if="index === breadcrumbs.length - 1"
                        aria-current="page"
                        class="font-semibold text-foreground"
                        >{{ crumb.name }}</span
                    >
                    <Link
                        v-else
                        :href="crumb.url"
                        class="hover:text-primary hover:underline"
                        >{{ crumb.name }}</Link
                    >
                </li>
            </ol>
        </nav>

        <main
            id="main"
            class="mx-auto w-full flex-1 px-4 py-6"
            :class="containerWidth"
        >
            <slot />
        </main>

        <footer class="mt-12 border-t bg-muted/60">
            <div
                class="mx-auto space-y-1 px-4 py-6 text-xs text-muted-foreground"
                :class="containerWidth"
            >
                <p class="font-semibold text-foreground">
                    <span class="text-primary">Nihongo Visual</span> · Hiểu ngữ
                    pháp tiếng Nhật bằng hình ảnh
                </p>
                <p>
                    Nihongo Visual đi theo trình tự bài học của giáo trình Minna
                    no Nihongo. Toàn bộ giải thích, ví dụ và hình minh hoạ do
                    Nihongo Visual tự biên soạn; đây không phải sản phẩm chính
                    thức của nhà xuất bản.
                </p>
                <!-- Required by the licence of the voices (App\Domain\Speech\Voicevox). -->
                <p>Giọng đọc: VOICEVOX:四国めたん, VOICEVOX:九州そら.</p>
            </div>
        </footer>
    </div>
</template>
