<script setup lang="ts">
import { computed } from 'vue';
import GrammarList from '@/components/public/GrammarList.vue';
import PageHeader from '@/components/public/PageHeader.vue';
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

    <PageHeader
        eyebrow="Ngữ pháp có sơ đồ trực quan"
        title="Ngữ pháp"
        description="Các mẫu ngữ pháp theo thứ tự bài học, mỗi mẫu đều có giải thích, ví dụ và lỗi hay gặp."
    />

    <p v-if="groups.length === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>
    <section v-for="group in groups" :key="group.key" class="mt-10">
        <h2 class="flex items-center gap-2 text-xl font-bold">
            <span
                class="h-6 w-1.5 rounded-full bg-primary"
                aria-hidden="true"
            />
            {{ group.title }}
        </h2>
        <GrammarList :items="group.items" class="mt-3" />
    </section>
</template>
