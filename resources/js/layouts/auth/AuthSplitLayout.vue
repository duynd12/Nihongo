<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Repeat, Shapes, TrendingUp } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import { home } from '@/routes';

/** Auth pages: brand panel on the left (large screens), the form on the right. */
defineProps<{
    title?: string;
    description?: string;
}>();

const benefits = [
    { icon: Shapes, text: 'Hiểu ngữ pháp qua sơ đồ, không học vẹt' },
    { icon: Repeat, text: 'Nhắc ôn từ vựng đúng lúc sắp quên' },
    { icon: TrendingUp, text: 'Theo dõi tiến độ và chủ đề còn yếu' },
];
</script>

<template>
    <div class="grid min-h-svh bg-background lg:grid-cols-2">
        <aside
            class="relative hidden overflow-hidden bg-primary p-12 text-primary-foreground lg:flex lg:flex-col lg:justify-between xl:p-16"
        >
            <span
                lang="ja"
                class="pointer-events-none absolute -right-16 -bottom-28 font-ja text-[26rem] leading-none font-bold opacity-10 select-none"
                aria-hidden="true"
                >学</span
            >
            <Link
                :href="home()"
                class="relative flex items-center gap-3 self-start text-xl font-bold tracking-tight"
            >
                <span
                    class="grid size-10 place-items-center rounded-xl bg-primary-foreground font-ja text-xl text-primary"
                    aria-hidden="true"
                    >日</span
                >
                Nihongo Visual
            </Link>

            <div class="relative max-w-lg">
                <JaText
                    text="{日本語|にほんご}を {勉強|べんきょう}しましょう。"
                    as="p"
                    class="text-3xl leading-loose font-bold xl:text-4xl"
                    :furigana="true"
                />
                <p class="mt-2 text-lg opacity-90">
                    Cùng học tiếng Nhật <b>bằng hình ảnh</b>, từ con số 0.
                </p>
                <ul class="mt-10 grid gap-4">
                    <li
                        v-for="benefit in benefits"
                        :key="benefit.text"
                        class="flex items-center gap-4 font-semibold"
                    >
                        <span
                            class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-foreground/15"
                        >
                            <component
                                :is="benefit.icon"
                                class="size-5"
                                aria-hidden="true"
                            />
                        </span>
                        {{ benefit.text }}
                    </li>
                </ul>
            </div>

            <p class="relative text-sm opacity-80">
                Ngữ pháp, từ vựng và kanji N5, N4
            </p>
        </aside>

        <main class="flex items-center justify-center px-6 py-10 md:px-10">
            <div class="w-full max-w-md">
                <Link
                    :href="home()"
                    class="mb-8 flex items-center gap-2.5 text-lg font-bold tracking-tight lg:hidden"
                >
                    <span
                        class="grid size-9 place-items-center rounded-lg bg-primary font-ja text-primary-foreground"
                        aria-hidden="true"
                        >日</span
                    >
                    <span
                        >Nihongo <span class="text-primary">Visual</span></span
                    >
                </Link>
                <h1 class="text-3xl font-bold tracking-tight">{{ title }}</h1>
                <p class="mt-2 mb-8 text-muted-foreground">
                    {{ description }}
                </p>
                <slot />
            </div>
        </main>
    </div>
</template>
