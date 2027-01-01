<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, ChevronDown, Scale, X } from '@lucide/vue';
import { computed, reactive } from 'vue';
import GrammarHero from '@/components/grammar/GrammarHero.vue';
import ExampleSentence from '@/components/japanese/ExampleSentence.vue';
import JaText from '@/components/japanese/JaText.vue';
import ExerciseLinks from '@/components/public/ExerciseLinks.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import { diagramSection } from '@/diagrams/placement';
import { roleAccents } from '@/lib/roles';
import type { ExerciseLink, GrammarDetail, Seo } from '@/types/content';

/**
 * Key points first: pattern, how to build it, examples, one diagram, common mistakes.
 * The longer explanations follow as closed sections, so nothing is lost and the page
 * can be read in one glance.
 */
const props = defineProps<{
    grammar: GrammarDetail;
    exercises: ExerciseLink[];
    seo: Seo;
}>();

const section = (key: string) =>
    props.grammar.sections.find((s) => s.key === key);

/** The header already shows the first example. */
const moreExamples = computed(() => props.grammar.examples.slice(1));

/** Rows that share the same "goes with" label show it once. */
const formationRows = computed(() => {
    const rules = props.grammar.formation_rules;

    return rules.map((rule, i) => {
        const first = rules[i - 1]?.input_label !== rule.input_label;
        let span = 1;

        while (first && rules[i + span]?.input_label === rule.input_label) {
            span++;
        }

        return { ...rule, span: first ? span : 0 };
    });
});

/** Without rules the written text is the only explanation of how to build the pattern. */
const formationTextFirst = computed(
    () =>
        props.grammar.formation_rules.length === 0 &&
        Boolean(section('formation')?.html),
);

/** The first diagram is part of the summary; the others sit with the text they illustrate. */
const diagrams = computed(() => {
    const present = new Set(
        props.grammar.sections
            .map((s) => s.key)
            .filter(
                (key) => !(key === 'formation' && formationTextFirst.value),
            ),
    );
    const main: GrammarDetail['diagrams'] = [];
    const bySection: Record<string, GrammarDetail['diagrams']> = {};

    props.grammar.diagrams.forEach((diagram, index) => {
        const key = diagramSection(diagram.type, present);

        if (index === 0 || key === 'top') {
            main.push(diagram);
        } else {
            (bySection[key] ??= []).push(diagram);
        }
    });

    return { main, bySection };
});

const details = computed(() =>
    props.grammar.sections.filter(({ key, html }) => {
        if (key === 'mistakes' || key === 'practice') {
            return false;
        }

        if (key === 'formation' && formationTextFirst.value) {
            return false;
        }

        return (
            Boolean(html) ||
            Boolean(diagrams.value.bySection[key]) ||
            (key === 'components' && props.grammar.components.length > 0) ||
            (key === 'comparison' && props.grammar.comparisons.length > 0)
        );
    }),
);

const facts = computed(() =>
    [
        { label: 'Nghĩa đen', text: props.grammar.literal_meaning_vi },
        {
            label: 'Góc nhìn người nói',
            text: props.grammar.speaker_perspective_vi,
        },
    ].filter((fact) => fact.text),
);

/** A diagram measures itself when mounted, so it is mounted again once its section is open. */
const opened = reactive<Record<string, boolean>>({});

function onToggle(key: string, event: Event): void {
    if ((event.target as HTMLDetailsElement).open) {
        opened[key] = true;
    }
}

const relationLabels: Record<string, string> = {
    related: 'Liên quan',
    prerequisite: 'Cần học trước',
    contrast: 'Dễ nhầm lẫn',
};

const summaryClass =
    'flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 hover:bg-secondary/50 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none focus-visible:ring-inset sm:px-5 [&::-webkit-details-marker]:hidden';
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="space-y-8">
        <GrammarHero :grammar="grammar" />

        <section v-if="formationRows.length > 0 || formationTextFirst">
            <h2 class="text-lg font-bold">Cách ghép</h2>
            <div
                v-if="formationRows.length > 0"
                class="mt-3 overflow-x-auto rounded-xl border bg-card"
            >
                <table class="w-full text-left">
                    <thead
                        class="border-b bg-secondary/60 text-sm text-secondary-foreground"
                    >
                        <tr>
                            <th class="px-4 py-2 font-medium sm:px-5">
                                Đi với
                            </th>
                            <th class="px-4 py-2 font-medium">Cấu trúc</th>
                            <th class="px-4 py-2 font-medium">Ví dụ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="(rule, index) in formationRows"
                            :key="index"
                            class="[&>td]:align-baseline"
                        >
                            <td
                                v-if="rule.span > 0"
                                :rowspan="rule.span"
                                class="px-4 py-3 break-keep sm:px-5"
                            >
                                {{ rule.input_label }}
                            </td>
                            <td class="px-4 py-3">
                                <JaText
                                    :text="rule.pattern"
                                    class="leading-[1.9] font-semibold text-primary"
                                />
                                <JaText
                                    v-if="rule.note_vi"
                                    :text="rule.note_vi"
                                    as="p"
                                    lang="vi"
                                    class="text-sm text-muted-foreground"
                                />
                            </td>
                            <td class="px-4 py-3">
                                <JaText
                                    v-if="rule.example_ja"
                                    :text="rule.example_ja"
                                    class="text-lg leading-[1.9]"
                                />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Server-rendered by SafeMarkdown: raw HTML escaped, unsafe links removed. -->
            <!-- eslint-disable vue/no-v-html -->
            <div
                v-else
                class="content-prose mt-3 max-w-[68ch]"
                v-html="section('formation')?.html"
            />
            <!-- eslint-enable vue/no-v-html -->
        </section>

        <section v-if="moreExamples.length > 0">
            <h2 class="text-lg font-bold">Ví dụ</h2>
            <ul class="mt-3 divide-y rounded-xl border bg-card px-4 sm:px-5">
                <li
                    v-for="(example, index) in moreExamples"
                    :key="index"
                    class="py-3"
                >
                    <ExampleSentence :example="example" split />
                </li>
            </ul>
        </section>

        <section v-if="diagrams.main.length > 0">
            <h2 class="text-lg font-bold">Sơ đồ</h2>
            <div class="mt-3 space-y-5">
                <DiagramHost
                    v-for="diagram in diagrams.main"
                    :key="diagram.id"
                    :diagram="diagram"
                    :role-labels="grammar.role_labels"
                />
            </div>
        </section>

        <section
            v-if="grammar.mistakes.length > 0 || section('mistakes')?.html"
        >
            <h2 class="text-lg font-bold">Lỗi hay gặp</h2>
            <!-- eslint-disable vue/no-v-html -->
            <div
                v-if="section('mistakes')?.html"
                class="content-prose mt-3 max-w-[68ch]"
                v-html="section('mistakes')?.html"
            />
            <!-- eslint-enable vue/no-v-html -->
            <ul
                v-if="grammar.mistakes.length > 0"
                class="mt-3 divide-y rounded-xl border bg-card px-4 sm:px-5"
            >
                <li
                    v-for="mistake in grammar.mistakes"
                    :key="mistake.wrong_ja"
                    class="py-3"
                >
                    <p class="flex items-baseline gap-2">
                        <X
                            class="size-4 shrink-0 translate-y-0.5 text-destructive-foreground"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Sai:</span>
                        <JaText
                            :text="mistake.wrong_ja"
                            class="text-lg leading-[1.9] text-muted-foreground"
                        />
                    </p>
                    <p class="flex items-baseline gap-2">
                        <Check
                            class="size-4 shrink-0 translate-y-0.5 text-success"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Đúng:</span>
                        <JaText
                            :text="mistake.correct_ja"
                            class="text-lg leading-[1.9] font-semibold"
                        />
                    </p>
                    <JaText
                        :text="mistake.explanation_vi"
                        as="p"
                        lang="vi"
                        class="mt-1 pl-6 text-sm text-muted-foreground has-[ruby]:leading-loose"
                    />
                </li>
            </ul>
        </section>

        <section v-if="details.length > 0 || facts.length > 0">
            <h2 class="text-lg font-bold">Giải thích chi tiết</h2>
            <div
                class="mt-3 divide-y overflow-hidden rounded-xl border bg-card"
            >
                <details
                    v-for="item in details"
                    :id="item.key"
                    :key="item.key"
                    class="group scroll-mt-28"
                    @toggle="onToggle(item.key, $event)"
                >
                    <summary :class="summaryClass">
                        <h3 class="font-medium">{{ item.heading }}</h3>
                        <ChevronDown
                            class="size-4 shrink-0 text-muted-foreground transition-transform group-open:rotate-180 motion-reduce:transition-none"
                            aria-hidden="true"
                        />
                    </summary>
                    <div class="space-y-4 px-4 pt-1 pb-5 sm:px-5">
                        <!-- eslint-disable vue/no-v-html -->
                        <div
                            v-if="item.html"
                            class="content-prose max-w-[68ch]"
                            v-html="item.html"
                        />
                        <!-- eslint-enable vue/no-v-html -->

                        <ul
                            v-if="
                                item.key === 'components' &&
                                grammar.components.length > 0
                            "
                            class="space-y-3"
                        >
                            <li
                                v-for="component in grammar.components"
                                :key="component.text_ja + component.role"
                                class="border-l-3 border-(--role) pl-3"
                                :class="roleAccents[component.role]"
                            >
                                <p
                                    class="flex flex-wrap items-baseline gap-x-3"
                                >
                                    <JaText
                                        :text="component.text_ja"
                                        class="text-lg leading-[1.9] font-semibold"
                                    />
                                    <JaText
                                        :text="component.meaning_vi"
                                        lang="vi"
                                    />
                                    <span
                                        class="text-sm text-muted-foreground"
                                        >{{ component.role_label }}</span
                                    >
                                </p>
                                <JaText
                                    v-if="component.explanation_vi"
                                    :text="component.explanation_vi"
                                    as="p"
                                    lang="vi"
                                    class="text-sm text-muted-foreground has-[ruby]:leading-loose"
                                />
                            </li>
                        </ul>

                        <DiagramHost
                            v-for="diagram in diagrams.bySection[item.key]"
                            :key="`${diagram.id}-${opened[item.key] ?? false}`"
                            :diagram="diagram"
                            :role-labels="grammar.role_labels"
                        />

                        <ul
                            v-if="
                                item.key === 'comparison' &&
                                grammar.comparisons.length > 0
                            "
                            class="space-y-1"
                        >
                            <li
                                v-for="comparison in grammar.comparisons"
                                :key="comparison.slug"
                            >
                                <Link
                                    :href="comparison.url"
                                    class="inline-flex items-center gap-2 py-1 font-medium text-primary hover:underline"
                                >
                                    <Scale
                                        class="size-4 shrink-0"
                                        aria-hidden="true"
                                    />
                                    Xem bảng so sánh: {{ comparison.title_vi }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </details>

                <details v-for="fact in facts" :key="fact.label" class="group">
                    <summary :class="summaryClass">
                        <h3 class="font-medium">{{ fact.label }}</h3>
                        <ChevronDown
                            class="size-4 shrink-0 text-muted-foreground transition-transform group-open:rotate-180 motion-reduce:transition-none"
                            aria-hidden="true"
                        />
                    </summary>
                    <JaText
                        :text="fact.text ?? ''"
                        as="p"
                        lang="vi"
                        class="max-w-[68ch] px-4 pt-1 pb-5 has-[ruby]:leading-loose sm:px-5"
                    />
                </details>
            </div>
        </section>

        <section v-if="exercises.length > 0 || section('practice')?.html">
            <h2 class="text-lg font-bold">Bài tập</h2>
            <!-- eslint-disable vue/no-v-html -->
            <div
                v-if="section('practice')?.html"
                class="content-prose mt-3 max-w-[68ch]"
                v-html="section('practice')?.html"
            />
            <!-- eslint-enable vue/no-v-html -->
            <ExerciseLinks
                v-if="exercises.length > 0"
                :items="exercises"
                class="mt-3"
            />
        </section>

        <section v-if="grammar.related.length > 0">
            <h2 class="text-lg font-bold">Ngữ pháp liên quan</h2>
            <ul class="mt-3 divide-y overflow-hidden rounded-xl border bg-card">
                <li v-for="item in grammar.related" :key="item.slug">
                    <Link
                        :href="item.url"
                        class="flex flex-wrap items-baseline gap-x-4 px-4 py-2 transition-colors hover:bg-secondary/50 sm:px-5"
                    >
                        <JaText
                            :text="item.structure_ja"
                            class="text-lg leading-[1.9] font-semibold text-primary"
                        />
                        <JaText :text="item.meaning_vi" lang="vi" />
                        <span
                            v-if="item.relation"
                            class="ml-auto text-sm text-muted-foreground"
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
            class="border-t pt-3 text-sm text-muted-foreground"
        >
            Tham khảo:
            <span
                v-for="(reference, index) in grammar.references"
                :key="reference.source_title"
                >{{ index > 0 ? '; ' : '' }}{{ reference.source_title
                }}{{ reference.locator ? `, ${reference.locator}` : '' }}</span
            >
        </footer>
    </article>
</template>
