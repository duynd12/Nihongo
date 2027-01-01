<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import { isLongPattern, patternParts } from '@/lib/pattern';
import { roleAccents } from '@/lib/roles';
import type { GrammarDetail } from '@/types/content';

/** The whole point at a glance: pattern, meaning, when to use it and one real sentence. */
const props = defineProps<{ grammar: GrammarDetail }>();

const parts = computed(() =>
    patternParts(props.grammar.structure_ja, props.grammar.components),
);
const example = computed(() => props.grammar.examples.at(0) ?? null);
</script>

<template>
    <header class="overflow-hidden rounded-2xl border bg-card">
        <div class="px-5 py-5 sm:px-7 sm:py-6">
            <p class="flex flex-wrap gap-x-3 text-sm font-medium text-primary">
                <Link :href="grammar.level.url" class="hover:underline">{{
                    grammar.level.title_vi
                }}</Link>
                <Link
                    v-if="grammar.lesson"
                    :href="grammar.lesson.url"
                    class="hover:underline"
                    >Bài {{ grammar.lesson.number }}:
                    {{ grammar.lesson.title_vi }}</Link
                >
            </p>

            <!-- Role names come from CSS (attr), so the heading text stays the pattern itself. -->
            <h1
                class="mt-4 flex flex-wrap items-stretch gap-2 font-bold"
                :class="
                    isLongPattern(grammar.structure_ja)
                        ? 'text-xl md:text-2xl'
                        : 'text-2xl md:text-3xl'
                "
            >
                <template v-for="(part, index) in parts" :key="index">
                    <span
                        v-if="part.role"
                        :data-label="part.label"
                        class="flex flex-col justify-end rounded-lg border border-b-3 border-b-(--role) bg-background px-3.5 pt-2 pb-1.5 after:mt-1 after:font-sans after:text-xs after:leading-snug after:font-normal after:whitespace-nowrap after:text-muted-foreground after:content-[attr(data-label)]"
                        :class="roleAccents[part.role]"
                    >
                        <JaText :text="part.text" />
                    </span>
                    <JaText
                        v-else-if="part.text.trim() !== ''"
                        :text="part.text"
                        class="self-center whitespace-pre-wrap"
                    />
                </template>
            </h1>

            <JaText
                :text="grammar.meaning_vi"
                as="p"
                lang="vi"
                class="mt-4 text-lg font-semibold text-primary"
            />
            <JaText
                v-if="grammar.function_vi"
                :text="grammar.function_vi"
                as="p"
                lang="vi"
                class="mt-1 max-w-[68ch] has-[ruby]:leading-loose"
            />
        </div>
        <div
            v-if="example"
            class="flex items-center gap-3 border-t bg-secondary px-5 py-3 sm:px-7"
        >
            <AudioButton
                v-if="example.audio"
                :src="example.audio.url"
                label="Nghe câu ví dụ"
            />
            <div>
                <JaText
                    :text="example.sentence_ja"
                    as="p"
                    class="text-xl leading-[1.9]"
                />
                <JaText
                    :text="example.translation_vi"
                    as="p"
                    lang="vi"
                    class="text-muted-foreground"
                />
            </div>
        </div>
    </header>
</template>
