<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import JaText from '@/components/japanese/JaText.vue';
import GrammarList from '@/components/public/GrammarList.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import type { ComparisonDetail, Seo } from '@/types/content';

defineProps<{ comparison: ComparisonDetail; seo: Seo }>();
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-4xl space-y-8">
        <header
            class="-mx-4 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8 md:py-9"
        >
            <p class="text-sm font-semibold text-primary">
                <Link :href="comparison.level.url" class="hover:underline">{{
                    comparison.level.code
                }}</Link>
                <span aria-hidden="true"> · </span>So sánh ngữ pháp
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight md:text-4xl">
                <JaText :text="comparison.title_vi" lang="vi" />
            </h1>
            <JaText
                :text="comparison.summary_vi"
                as="p"
                lang="vi"
                class="mt-3 text-lg text-secondary-foreground"
            />
        </header>

        <DiagramHost
            v-if="comparison.diagram"
            :diagram="comparison.diagram"
            :grammar-urls="comparison.grammar_urls"
        />

        <!-- Server-rendered by SafeMarkdown: raw HTML escaped, unsafe links removed. -->
        <!-- eslint-disable-next-line vue/no-v-html -->
        <div
            v-if="comparison.html"
            class="content-prose"
            v-html="comparison.html"
        />

        <section>
            <h2 class="text-xl font-bold">Học từng mẫu</h2>
            <GrammarList :items="comparison.grammar" class="mt-3" />
        </section>
    </article>
</template>
