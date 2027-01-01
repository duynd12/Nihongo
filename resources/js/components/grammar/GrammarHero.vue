<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import { isLongPattern, patternParts } from '@/lib/pattern';
import { roleUnderlines } from '@/lib/roles';
import type { GrammarDetail } from '@/types/content';

/**
 * The pattern as the lead of the page: each part underlined in its role colour, which the
 * component cards and diagrams below repeat, followed by one real sentence.
 */
const props = defineProps<{ grammar: GrammarDetail }>();

const parts = computed(() =>
    patternParts(props.grammar.structure_ja, props.grammar.components),
);
const example = computed(() => props.grammar.examples.at(0) ?? null);
</script>

<template>
    <header
        class="overflow-hidden rounded-3xl bg-hero text-hero-foreground shadow-lg shadow-hero/20"
    >
        <div class="px-6 py-8 md:px-10 md:py-10">
            <p class="flex flex-wrap gap-2 text-sm font-semibold">
                <Link
                    :href="grammar.level.url"
                    class="rounded-full bg-white/15 px-3 py-1 hover:bg-white/25"
                    >{{ grammar.level.code }}</Link
                >
                <Link
                    v-if="grammar.lesson"
                    :href="grammar.lesson.url"
                    class="rounded-full bg-white/15 px-3 py-1 hover:bg-white/25"
                    >Bài {{ grammar.lesson.number }}</Link
                >
            </p>

            <!-- Role names come from CSS (attr), so the heading text stays the pattern itself. -->
            <h1
                class="mt-6 flex flex-wrap items-baseline gap-x-1 gap-y-4 font-bold text-balance"
                :class="
                    isLongPattern(grammar.structure_ja)
                        ? 'text-2xl md:text-4xl'
                        : 'text-4xl md:text-6xl'
                "
            >
                <template v-for="(part, index) in parts" :key="index">
                    <JaText
                        v-if="part.role"
                        :text="part.text"
                        :data-label="part.label"
                        class="inline-block after:mt-2 after:block after:border-t-4 after:pt-1.5 after:font-sans after:text-sm after:leading-snug after:font-semibold after:whitespace-nowrap after:text-hero-foreground/80 after:content-[attr(data-label)]"
                        :class="roleUnderlines[part.role]"
                    />
                    <JaText
                        v-else
                        :text="part.text"
                        class="whitespace-pre-wrap"
                    />
                </template>
            </h1>

            <JaText
                :text="grammar.meaning_vi"
                as="p"
                lang="vi"
                class="mt-6 text-xl font-bold text-balance md:text-2xl"
            />
            <p
                v-if="grammar.romaji"
                class="mt-1 text-base text-hero-foreground/75"
            >
                {{ grammar.romaji }}
            </p>
        </div>

        <div
            v-if="example"
            class="flex flex-wrap items-end gap-x-8 gap-y-1 bg-black/15 px-6 py-4 md:px-10"
        >
            <JaText
                :text="example.sentence_ja"
                as="p"
                class="text-2xl leading-loose"
            />
            <JaText
                :text="example.translation_vi"
                as="p"
                lang="vi"
                class="pb-2 text-lg font-semibold text-hero-foreground/90"
            />
        </div>
    </header>
</template>
