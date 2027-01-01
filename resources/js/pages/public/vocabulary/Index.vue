<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import LevelSwitcher from '@/components/public/LevelSwitcher.vue';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import type {
    LevelLink,
    LevelSummary,
    PageMeta,
    Seo,
    VocabularySummary,
} from '@/types/content';

const props = defineProps<{
    data: VocabularySummary[];
    meta: PageMeta;
    level: LevelSummary | null;
    levels: LevelLink[];
    seo: Seo;
}>();

/** The first level is the default list, so its URLs carry no level. */
const pageUrl = (page: number) =>
    vocabularyIndex({
        query: {
            level:
                props.level?.slug === props.levels[0]?.slug
                    ? undefined
                    : props.level?.slug,
            page: page === 1 ? undefined : page,
        },
    });
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        :title="level ? `Từ vựng ${level.code}` : 'Từ vựng'"
        description="Xếp theo thứ tự bài học. Chọn một từ để xem cách đọc, loại từ và câu ví dụ."
    >
        <LevelSwitcher
            :levels="levels"
            :current="level?.slug ?? null"
            unit="từ"
            class="mt-5"
        />
    </PageHeader>

    <p v-if="data.length === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>
    <VocabularyList v-else :words="data" class="mt-8" />

    <nav
        v-if="meta.last_page > 1"
        aria-label="Phân trang"
        class="mt-8 flex items-center justify-between text-sm"
    >
        <Link
            v-if="meta.current_page > 1"
            :href="pageUrl(meta.current_page - 1)"
            rel="prev"
            class="rounded-xl border bg-card px-4 py-2 font-semibold text-primary hover:border-primary"
            >Trang trước</Link
        >
        <span v-else />
        <span class="text-muted-foreground"
            >Trang <b class="text-foreground">{{ meta.current_page }}</b> /
            {{ meta.last_page }}</span
        >
        <Link
            v-if="meta.current_page < meta.last_page"
            :href="pageUrl(meta.current_page + 1)"
            rel="next"
            class="rounded-xl border bg-card px-4 py-2 font-semibold text-primary hover:border-primary"
            >Trang sau</Link
        >
        <span v-else />
    </nav>
</template>
