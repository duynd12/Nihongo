<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import VocabularyList from '@/components/public/VocabularyList.vue';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import type { PageMeta, Seo, VocabularySummary } from '@/types/content';

defineProps<{ data: VocabularySummary[]; meta: PageMeta; seo: Seo }>();

const pageUrl = (page: number) =>
    page === 1 ? vocabularyIndex() : vocabularyIndex({ query: { page } });
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        eyebrow="Từ vựng theo bài học"
        title="Từ vựng"
        description="Chọn một từ để xem cách đọc, loại từ và câu ví dụ."
    />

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
