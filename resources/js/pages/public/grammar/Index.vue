<script setup lang="ts">
import { computed } from 'vue';
import GrammarList from '@/components/public/GrammarList.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import type { GrammarSummary, Seo } from '@/types/content';

const props = defineProps<{ grammar: GrammarSummary[]; seo: Seo }>();

/** The server sends curriculum order; group consecutive items by level and lesson. */
const groups = computed(() => {
    const result: { key: string; title: string; items: GrammarSummary[] }[] =
        [];

    for (const item of props.grammar) {
        const key = `${item.level_code}-${item.lesson_number ?? 'other'}`;
        const title =
            item.lesson_number != null
                ? `${item.level_code} · Bài ${item.lesson_number}`
                : `${item.level_code} · Ngoài bài học`;
        const last = result.at(-1);

        if (last?.key === key) {
            last.items.push(item);
        } else {
            result.push({ key, title, items: [item] });
        }
    }

    return result;
});
</script>

<template>
    <SeoHead :seo="seo" />

    <h1 class="text-3xl font-semibold tracking-tight">Ngữ pháp</h1>
    <p class="mt-3 max-w-2xl text-muted-foreground">
        Các mẫu ngữ pháp theo thứ tự bài học, mỗi mẫu đều có giải thích, ví dụ
        và lỗi hay gặp.
    </p>

    <p v-if="groups.length === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>
    <section v-for="group in groups" :key="group.key" class="mt-8">
        <h2 class="text-lg font-semibold">{{ group.title }}</h2>
        <GrammarList :items="group.items" class="mt-3" />
    </section>
</template>
