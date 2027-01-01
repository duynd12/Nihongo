<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import type { GrammarDetail } from '@/types/content';

/** Lesson steps. Beside the text on wide screens (marks the step being read), folded on small ones. */
const props = defineProps<{ sections: GrammarDetail['sections'] }>();

const current = ref(props.sections.at(0)?.key ?? null);
let observer: IntersectionObserver | null = null;

onMounted(() => {
    if (typeof IntersectionObserver === 'undefined') {
        return;
    }
    // A thin band near the top of the screen: the section crossing it is being read.
    observer = new IntersectionObserver(
        (entries) => {
            const hit = entries.find((entry) => entry.isIntersecting);

            if (hit) {
                current.value = hit.target.id;
            }
        },
        { rootMargin: '-25% 0px -70% 0px' },
    );
    for (const { key } of props.sections) {
        const element = document.getElementById(key);

        if (element) {
            observer.observe(element);
        }
    }
});

onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <div>
        <nav
            aria-label="Mục lục"
            class="sticky top-24 hidden max-h-[calc(100vh-7rem)] overflow-y-auto lg:block"
        >
            <p class="font-bold">Nội dung bài</p>
            <ol class="mt-3 border-l-2">
                <li v-for="section in sections" :key="section.key">
                    <a
                        :href="`#${section.key}`"
                        :aria-current="
                            current === section.key ? 'location' : undefined
                        "
                        class="-ml-0.5 flex gap-2.5 rounded-r-md border-l-2 border-transparent py-2 pr-2 pl-4 text-muted-foreground transition-colors hover:text-primary focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none aria-[current]:border-primary aria-[current]:bg-secondary/60 aria-[current]:font-semibold aria-[current]:text-primary"
                        ><span class="w-4 shrink-0 tabular-nums">{{
                            section.position
                        }}</span>{{ section.heading }}</a
                    >
                </li>
            </ol>
        </nav>

        <details class="rounded-xl bg-secondary/60 px-4 py-3 lg:hidden">
            <summary class="cursor-pointer font-bold text-primary">
                Nội dung bài ({{ sections.length }} phần)
            </summary>
            <ol class="mt-2">
                <li v-for="section in sections" :key="section.key">
                    <a :href="`#${section.key}`" class="flex gap-2.5 py-2"
                        ><span class="w-4 shrink-0 font-semibold">{{
                            section.position
                        }}</span>{{ section.heading }}</a
                    >
                </li>
            </ol>
        </details>
    </div>
</template>
