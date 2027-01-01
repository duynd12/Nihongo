<script setup lang="ts">
import { computed } from 'vue';
import GrammarList from '@/components/public/GrammarList.vue';
import LevelSwitcher from '@/components/public/LevelSwitcher.vue';
import PageHeader from '@/components/public/PageHeader.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import type {
    GrammarSummary,
    LevelLink,
    LevelSummary,
    Seo,
} from '@/types/content';

const props = defineProps<{
    grammar: GrammarSummary[];
    level: LevelSummary | null;
    levels: LevelLink[];
    seo: Seo;
}>();

/** The server sends curriculum order; group consecutive items by level and lesson. */
const groups = computed(() => {
    const result: {
        key: string;
        title: string;
        short: string;
        items: GrammarSummary[];
    }[] = [];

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
            result.push({
                key,
                title,
                short: String(item.lesson_number ?? 'Khác'),
                items: [item],
            });
        }
    }

    return result;
});
</script>

<template>
    <SeoHead :seo="seo" />

    <PageHeader
        :title="level ? `Ngữ pháp ${level.code}` : 'Ngữ pháp'"
        description="Các mẫu ngữ pháp theo thứ tự bài học, mỗi mẫu đều có giải thích, ví dụ và lỗi hay gặp."
    >
        <LevelSwitcher
            :levels="levels"
            :current="level?.slug ?? null"
            unit="mẫu"
            class="mt-5"
        />
    </PageHeader>

    <p v-if="groups.length === 0" class="mt-6 text-sm text-muted-foreground">
        Nội dung đang được biên soạn.
    </p>
    <div
        v-else
        class="mt-10 grid gap-x-14 gap-y-8 lg:grid-cols-[15rem_minmax(0,1fr)]"
    >
        <nav aria-label="Chọn bài" class="lg:sticky lg:top-24 lg:self-start">
            <p class="font-bold">Chọn bài</p>
            <ol class="mt-3 flex flex-wrap gap-2 lg:grid lg:grid-cols-5">
                <li v-for="group in groups" :key="group.key">
                    <a
                        :href="`#${group.key}`"
                        :aria-label="group.title"
                        class="press grid h-11 min-w-11 place-items-center rounded-lg bg-secondary px-2 font-semibold text-secondary-foreground hover:bg-primary hover:text-primary-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                        >{{ group.short }}</a
                    >
                </li>
            </ol>
        </nav>
        <div class="min-w-0 space-y-12">
            <section
                v-for="group in groups"
                :id="group.key"
                :key="group.key"
                class="scroll-mt-28"
            >
                <h2 class="text-2xl font-bold">{{ group.title }}</h2>
                <GrammarList :items="group.items" class="mt-4" />
            </section>
        </div>
    </div>
</template>
