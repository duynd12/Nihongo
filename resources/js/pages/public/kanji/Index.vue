<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import KanjiReadingsGuide from '@/components/public/KanjiReadingsGuide.vue';
import LevelSwitcher from '@/components/public/LevelSwitcher.vue';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import type { KanjiGroup, LevelLink, LevelSummary, Seo } from '@/types/content';

defineProps<{
    groups: KanjiGroup[];
    total: number;
    level: LevelSummary | null;
    levels: LevelLink[];
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        :title="level ? `Kanji ${level.code}` : 'Kanji'"
        description="Chọn một chữ để xem âm Hán Việt, cách đọc, mẹo nhớ và từ ví dụ."
    >
        <p v-if="total > 0" class="mt-3 text-sm">
            <b class="text-primary">{{ total }}</b> chữ. JLPT không công bố danh
            sách chính thức, đây là các chữ thường gặp ở trình độ
            {{ level?.code }}.
        </p>
        <LevelSwitcher
            :levels="levels"
            :current="level?.slug ?? null"
            unit="chữ"
            class="mt-5"
        />
    </PageHeader>

    <p v-if="total === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>

    <template v-else>
        <KanjiReadingsGuide
            :open="level?.slug === levels[0]?.slug"
            class="mt-6"
        />

        <nav aria-label="Chủ đề" class="mt-6 flex flex-wrap gap-2">
            <a
                v-for="group in groups"
                :key="group.topic"
                :href="`#${group.topic}`"
                class="press inline-flex min-h-11 items-center rounded-full border bg-card px-4 text-sm font-semibold text-primary hover:border-primary"
                >{{ group.label }}</a
            >
        </nav>

        <section
            v-for="group in groups"
            :id="group.topic"
            :key="group.topic"
            class="mt-8 scroll-mt-28"
        >
            <h2 class="text-xl font-bold">
                {{ group.label }}
                <span class="text-base text-primary"
                    >({{ group.kanji.length }})</span
                >
            </h2>
            <ul
                class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6"
            >
                <li v-for="item in group.kanji" :key="item.slug">
                    <Link
                        :href="item.url"
                        class="group flex h-full flex-col items-center rounded-2xl border bg-card p-4 text-center shadow-sm transition hover:border-primary hover:shadow-md"
                    >
                        <span
                            lang="ja"
                            class="font-ja text-5xl font-bold group-hover:text-primary"
                            >{{ item.character }}</span
                        >
                        <span class="mt-3 font-bold text-primary">{{
                            item.han_viet
                        }}</span>
                        <span class="text-sm text-muted-foreground">{{
                            item.meaning_vi
                        }}</span>
                    </Link>
                </li>
            </ul>
        </section>
    </template>
</template>
