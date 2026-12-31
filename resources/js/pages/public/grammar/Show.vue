<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, Scale, X } from '@lucide/vue';
import { computed } from 'vue';
import ExampleSentence from '@/components/japanese/ExampleSentence.vue';
import JaText from '@/components/japanese/JaText.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import { diagramSection } from '@/diagrams/placement';
import { roleStyles } from '@/lib/roles';
import type { GrammarDetail, Seo } from '@/types/content';

const props = defineProps<{ grammar: GrammarDetail; seo: Seo }>();

/** Each diagram is shown inside the teaching step it illustrates (see placement.ts). */
const diagramsBySection = computed(() => {
    const present = new Set(props.grammar.sections.map((s) => s.key));
    const groups: Record<string, GrammarDetail['diagrams']> = {};

    for (const diagram of props.grammar.diagrams) {
        const key = diagramSection(diagram.type, present);
        (groups[key] ??= []).push(diagram);
    }

    return groups;
});

const relationLabels: Record<string, string> = {
    related: 'Liên quan',
    prerequisite: 'Cần học trước',
    contrast: 'Dễ nhầm lẫn',
};
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <header>
            <p class="flex flex-wrap gap-2 text-sm text-muted-foreground">
                <Link :href="grammar.level.url" class="hover:underline">{{
                    grammar.level.code
                }}</Link>
                <template v-if="grammar.lesson">
                    <span aria-hidden="true">·</span>
                    <Link :href="grammar.lesson.url" class="hover:underline"
                        >Bài {{ grammar.lesson.number }}</Link
                    >
                </template>
            </p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight">
                <JaText :text="grammar.structure_ja" />
            </h1>
            <p class="mt-2 text-xl">{{ grammar.meaning_vi }}</p>
            <p
                v-if="grammar.romaji"
                class="mt-1 text-sm text-muted-foreground italic"
            >
                {{ grammar.romaji }}
            </p>
        </header>

        <dl
            v-if="
                grammar.literal_meaning_vi ||
                grammar.function_vi ||
                grammar.speaker_perspective_vi
            "
            class="mt-6 grid gap-4 rounded-lg border bg-muted/40 p-4 text-sm sm:grid-cols-3"
        >
            <div v-if="grammar.literal_meaning_vi">
                <dt class="font-medium">Nghĩa đen</dt>
                <dd class="mt-1 text-muted-foreground">
                    {{ grammar.literal_meaning_vi }}
                </dd>
            </div>
            <div v-if="grammar.function_vi">
                <dt class="font-medium">Chức năng ngữ pháp</dt>
                <dd class="mt-1 text-muted-foreground">
                    {{ grammar.function_vi }}
                </dd>
            </div>
            <div v-if="grammar.speaker_perspective_vi">
                <dt class="font-medium">Góc nhìn người nói</dt>
                <dd class="mt-1 text-muted-foreground">
                    {{ grammar.speaker_perspective_vi }}
                </dd>
            </div>
        </dl>

        <nav
            v-if="grammar.sections.length > 1"
            aria-label="Mục lục"
            class="mt-6 text-sm"
        >
            <p class="font-medium">Nội dung bài</p>
            <ol class="mt-2 space-y-1">
                <li v-for="section in grammar.sections" :key="section.key">
                    <a
                        :href="`#${section.key}`"
                        class="text-muted-foreground hover:text-foreground hover:underline"
                        >{{ section.position }}. {{ section.heading }}</a
                    >
                </li>
            </ol>
        </nav>

        <div v-if="diagramsBySection.top" class="mt-8 space-y-6">
            <DiagramHost
                v-for="diagram in diagramsBySection.top"
                :key="diagram.id"
                :diagram="diagram"
                :role-labels="grammar.role_labels"
            />
        </div>

        <section
            v-for="section in grammar.sections"
            :id="section.key"
            :key="section.key"
            class="mt-10 scroll-mt-6"
        >
            <h2 class="text-xl font-semibold">
                {{ section.position }}. {{ section.heading }}
            </h2>

            <!-- Server-rendered by SafeMarkdown: raw HTML escaped, unsafe links removed. -->
            <!-- eslint-disable-next-line vue/no-v-html -->
            <div
                v-if="section.html"
                class="content-prose mt-3"
                v-html="section.html"
            />

            <div
                v-if="
                    section.key === 'formation' &&
                    grammar.formation_rules.length > 0
                "
                class="mt-4 overflow-x-auto"
            >
                <table class="w-full border-collapse text-sm">
                    <thead>
                        <tr class="text-left">
                            <th class="border px-3 py-2 font-medium">Đi với</th>
                            <th class="border px-3 py-2 font-medium">
                                Cấu trúc
                            </th>
                            <th class="border px-3 py-2 font-medium">Ví dụ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="rule in grammar.formation_rules"
                            :key="rule.input_form + rule.pattern"
                        >
                            <td class="border px-3 py-2">
                                {{ rule.input_label }}
                            </td>
                            <td class="border px-3 py-2">
                                <JaText :text="rule.pattern" />
                                <p
                                    v-if="rule.note_vi"
                                    class="mt-1 text-xs text-muted-foreground"
                                >
                                    {{ rule.note_vi }}
                                </p>
                            </td>
                            <td class="border px-3 py-2">
                                <JaText
                                    v-if="rule.example_ja"
                                    :text="rule.example_ja"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <ul
                v-if="
                    section.key === 'components' &&
                    grammar.components.length > 0
                "
                class="mt-4 grid gap-3 sm:grid-cols-2"
            >
                <li
                    v-for="component in grammar.components"
                    :key="component.text_ja + component.role"
                    :class="[
                        'rounded-lg border p-3',
                        roleStyles[component.role],
                    ]"
                >
                    <p class="flex items-baseline justify-between gap-2">
                        <JaText :text="component.text_ja" class="text-lg" />
                        <span class="text-xs font-medium">{{
                            component.role_label
                        }}</span>
                    </p>
                    <p class="mt-1 text-sm font-medium">
                        {{ component.meaning_vi }}
                    </p>
                    <p v-if="component.explanation_vi" class="mt-1 text-sm">
                        {{ component.explanation_vi }}
                    </p>
                </li>
            </ul>

            <ul
                v-if="section.key === 'mistakes' && grammar.mistakes.length > 0"
                class="mt-4 space-y-3"
            >
                <li
                    v-for="mistake in grammar.mistakes"
                    :key="mistake.wrong_ja"
                    class="rounded-lg border p-4"
                >
                    <p class="flex items-start gap-2">
                        <X
                            class="mt-1 size-4 shrink-0 text-destructive"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Sai:</span>
                        <JaText
                            :text="mistake.wrong_ja"
                            class="text-muted-foreground line-through"
                        />
                    </p>
                    <p class="mt-1 flex items-start gap-2">
                        <Check
                            class="mt-1 size-4 shrink-0 text-emerald-600"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Đúng:</span>
                        <JaText :text="mistake.correct_ja" />
                    </p>
                    <p class="mt-2 text-sm">{{ mistake.explanation_vi }}</p>
                </li>
            </ul>

            <div v-if="diagramsBySection[section.key]" class="mt-6 space-y-6">
                <DiagramHost
                    v-for="diagram in diagramsBySection[section.key]"
                    :key="diagram.id"
                    :diagram="diagram"
                    :role-labels="grammar.role_labels"
                />
            </div>

            <ul
                v-if="
                    section.key === 'comparison' &&
                    grammar.comparisons.length > 0
                "
                class="mt-4 space-y-2"
            >
                <li
                    v-for="comparison in grammar.comparisons"
                    :key="comparison.slug"
                >
                    <Link
                        :href="comparison.url"
                        class="flex items-center gap-2 rounded-md border p-3 text-sm hover:border-primary"
                    >
                        <Scale class="size-4 text-primary" aria-hidden="true" />
                        Xem bảng so sánh: {{ comparison.title_vi }}
                    </Link>
                </li>
            </ul>

            <!-- Examples follow "how is it formed", once learners know the pattern. -->
            <div
                v-if="
                    section.key === 'formation' && grammar.examples.length > 0
                "
                class="mt-6"
            >
                <h3 class="font-medium">Ví dụ</h3>
                <ol class="mt-3 space-y-4">
                    <li
                        v-for="(example, index) in grammar.examples"
                        :key="index"
                        class="rounded-lg border p-4"
                    >
                        <ExampleSentence :example="example" />
                    </li>
                </ol>
            </div>
        </section>

        <section v-if="grammar.related.length > 0" class="mt-10">
            <h2 class="text-xl font-semibold">Ngữ pháp liên quan</h2>
            <ul class="mt-3 space-y-2">
                <li v-for="item in grammar.related" :key="item.slug">
                    <Link
                        :href="item.url"
                        class="flex flex-wrap items-baseline gap-x-3 rounded-md border p-3 hover:border-primary"
                    >
                        <JaText :text="item.structure_ja" class="font-medium" />
                        <span class="text-sm">{{ item.meaning_vi }}</span>
                        <span
                            v-if="item.relation"
                            class="ml-auto text-xs text-muted-foreground"
                            >{{
                                relationLabels[item.relation] ?? item.relation
                            }}</span
                        >
                    </Link>
                </li>
            </ul>
        </section>

        <footer
            v-if="grammar.references.length > 0"
            class="mt-10 border-t pt-4 text-xs text-muted-foreground"
        >
            <p class="font-medium">Tham khảo</p>
            <ul class="mt-1 space-y-0.5">
                <li
                    v-for="reference in grammar.references"
                    :key="reference.source_title"
                >
                    {{ reference.source_title
                    }}<template v-if="reference.locator">
                        – {{ reference.locator }}</template
                    >
                </li>
            </ul>
        </footer>
    </article>
</template>
