<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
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

    <h1 class="text-3xl font-semibold tracking-tight">Từ vựng</h1>
    <p class="mt-3 max-w-2xl text-muted-foreground">
        Từ vựng theo thứ tự bài học. Chọn một từ để xem cách đọc, loại từ và câu
        ví dụ.
    </p>

    <p v-if="data.length === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>
    <VocabularyList v-else :words="data" class="mt-6" />

    <nav
        v-if="meta.last_page > 1"
        aria-label="Phân trang"
        class="mt-8 flex items-center justify-between text-sm"
    >
        <Link
            v-if="meta.current_page > 1"
            :href="pageUrl(meta.current_page - 1)"
            rel="prev"
            class="rounded-md border px-3 py-1.5 hover:bg-accent"
            >Trang trước</Link
        >
        <span v-else />
        <span class="text-muted-foreground"
            >Trang {{ meta.current_page }} / {{ meta.last_page }}</span
        >
        <Link
            v-if="meta.current_page < meta.last_page"
            :href="pageUrl(meta.current_page + 1)"
            rel="next"
            class="rounded-md border px-3 py-1.5 hover:bg-accent"
            >Trang sau</Link
        >
        <span v-else />
    </nav>
</template>
