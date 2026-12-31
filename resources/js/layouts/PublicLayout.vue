<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, Languages } from '@lucide/vue';
import { computed } from 'vue';
import { useFurigana } from '@/composables/useFurigana';
import { dashboard, home, login, register } from '@/routes';
import { index as grammarIndex } from '@/routes/grammar';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import type { Seo } from '@/types/content';

const page = usePage<{ seo?: Seo }>();
const breadcrumbs = computed(() => page.props.seo?.breadcrumbs ?? []);
const user = computed(() => page.props.auth.user);
const currentPath = computed(() => page.url.split('?')[0]);

const { visible: furiganaVisible, toggle: toggleFurigana } = useFurigana();

const nav = [
    { label: 'Ngữ pháp', href: grammarIndex().url },
    { label: 'Từ vựng', href: vocabularyIndex().url },
];

const isActive = (href: string) => {
    const path = new URL(href, 'http://x').pathname;

    return (
        currentPath.value === path || currentPath.value.startsWith(`${path}/`)
    );
};
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <a
            href="#main"
            class="sr-only rounded-md bg-primary px-3 py-2 text-primary-foreground focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50"
            >Bỏ qua điều hướng</a
        >

        <header class="border-b">
            <div
                class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3"
            >
                <Link
                    :href="home()"
                    class="flex items-center gap-2 font-semibold"
                >
                    <BookOpen class="size-5 text-primary" aria-hidden="true" />
                    Nihongo Visual
                </Link>

                <nav aria-label="Chính" class="flex items-center gap-1 text-sm">
                    <Link
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        class="rounded-md px-3 py-1.5 text-muted-foreground hover:bg-accent hover:text-accent-foreground aria-[current=page]:bg-accent aria-[current=page]:text-foreground"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="ml-auto flex items-center gap-2 text-sm">
                    <button
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1.5 hover:bg-accent"
                        :aria-pressed="furiganaVisible"
                        @click="toggleFurigana"
                    >
                        <Languages class="size-4" aria-hidden="true" />
                        {{ furiganaVisible ? 'Ẩn furigana' : 'Hiện furigana' }}
                    </button>
                    <Link
                        v-if="user"
                        :href="dashboard()"
                        class="rounded-md border px-3 py-1.5 hover:bg-accent"
                        >Góc học tập</Link
                    >
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-md px-3 py-1.5 hover:bg-accent"
                            >Đăng nhập</Link
                        >
                        <Link
                            :href="register()"
                            class="rounded-md bg-primary px-3 py-1.5 text-primary-foreground hover:bg-primary/90"
                            >Đăng ký</Link
                        >
                    </template>
                </div>
            </div>
        </header>

        <nav
            v-if="breadcrumbs.length > 1"
            aria-label="Breadcrumb"
            class="mx-auto w-full max-w-5xl px-4 pt-4 text-sm text-muted-foreground"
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
                        class="text-foreground"
                        >{{ crumb.name }}</span
                    >
                    <Link v-else :href="crumb.url" class="hover:underline">{{
                        crumb.name
                    }}</Link>
                </li>
            </ol>
        </nav>

        <main id="main" class="mx-auto w-full max-w-5xl flex-1 px-4 py-6">
            <slot />
        </main>

        <footer class="border-t">
            <div
                class="mx-auto max-w-5xl space-y-1 px-4 py-6 text-xs text-muted-foreground"
            >
                <p>
                    Nihongo Visual đi theo trình tự bài học của giáo trình Minna
                    no Nihongo. Toàn bộ giải thích, ví dụ và hình minh hoạ do
                    Nihongo Visual tự biên soạn; đây không phải sản phẩm chính
                    thức của nhà xuất bản.
                </p>
            </div>
        </footer>
    </div>
</template>
