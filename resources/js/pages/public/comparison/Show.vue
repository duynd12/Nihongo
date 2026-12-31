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
        <header>
            <p class="text-sm text-muted-foreground">
                <Link :href="comparison.level.url" class="hover:underline">{{
                    comparison.level.code
                }}</Link>
                <span aria-hidden="true"> · </span>So sánh ngữ pháp
            </p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">
                <JaText :text="comparison.title_vi" lang="vi" />
            </h1>
            <JaText
                :text="comparison.summary_vi"
                as="p"
                lang="vi"
                class="mt-2 text-lg text-muted-foreground"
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
            <h2 class="text-xl font-semibold">Học từng mẫu</h2>
            <GrammarList :items="comparison.grammar" class="mt-3" />
        </section>
    </article>
</template>
