<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import type { PageMeta } from '@/types/admin';

defineProps<{ meta: PageMeta }>();

const current = usePage();

/** Same URL (keeping filters) with another page number. Works without window (SSR-safe). */
function pageUrl(page: number): string {
    const url = new URL(current.url, 'http://local');
    url.searchParams.set('page', String(page));

    return url.pathname + url.search;
}
</script>

<template>
    <nav
        v-if="meta.last_page > 1"
        aria-label="Phân trang"
        class="flex items-center justify-between gap-3 text-sm"
    >
        <Link
            v-if="meta.current_page > 1"
            :href="pageUrl(meta.current_page - 1)"
            preserve-scroll
            class="rounded-lg border bg-card px-3 py-1.5 font-semibold text-primary hover:border-primary"
            >Trang trước</Link
        >
        <span v-else />
        <span class="text-muted-foreground"
            >Trang <b class="text-foreground">{{ meta.current_page }}</b> /
            {{ meta.last_page }} · {{ meta.total }} mục</span
        >
        <Link
            v-if="meta.current_page < meta.last_page"
            :href="pageUrl(meta.current_page + 1)"
            preserve-scroll
            class="rounded-lg border bg-card px-3 py-1.5 font-semibold text-primary hover:border-primary"
            >Trang sau</Link
        >
        <span v-else />
    </nav>
</template>
