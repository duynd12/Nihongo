<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, Scale, X } from '@lucide/vue';
import { computed } from 'vue';
import GrammarHero from '@/components/grammar/GrammarHero.vue';
import GrammarToc from '@/components/grammar/GrammarToc.vue';
import ExampleSentence from '@/components/japanese/ExampleSentence.vue';
import JaText from '@/components/japanese/JaText.vue';
import ExerciseLinks from '@/components/public/ExerciseLinks.vue';
import SeoHead from '@/components/public/SeoHead.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import { diagramSection } from '@/diagrams/placement';
import { roleStyles } from '@/lib/roles';
import type { ExerciseLink, GrammarDetail, Seo } from '@/types/content';

const props = defineProps<{
    grammar: GrammarDetail;
    exercises: ExerciseLink[];
    seo: Seo;
}>();

/** Step 9 (practice) lists the exercises; without that step they get their own block. */
const hasPracticeStep = computed(() =>
    props.grammar.sections.some((s) => s.key === 'practice'),
);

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

/** Short facts under the header; only the ones that were written. */
const facts = computed(() =>
    [
        { label: 'Nghĩa đen', text: props.grammar.literal_meaning_vi },
        { label: 'Chức năng ngữ pháp', text: props.grammar.function_vi },
        {
            label: 'Góc nhìn người nói',
            text: props.grammar.speaker_perspective_vi,
        },
    ].filter((fact) => fact.text),
);

const relationLabels: Record<string, string> = {
    related: 'Liên quan',
    prerequisite: 'Cần học trước',
    contrast: 'Dễ nhầm lẫn',
};
</script>

<template>
    <SeoHead :seo="seo" />

    <article>
        <GrammarHero :grammar="grammar" />

        <dl
            v-if="facts.length > 0"
            class="mt-8 flex flex-col gap-6 md:flex-row md:gap-0 md:divide-x"
        >
            <div
                v-for="fact in facts"
                :key="fact.label"
                class="flex-1 md:px-8 md:first:pl-0 md:last:pr-0"
            >
                <dt class="font-bold text-primary">{{ fact.label }}</dt>
                <JaText
                    :text="fact.text ?? ''"
                    as="dd"
                    lang="vi"
                    class="mt-1.5 leading-relaxed"
                />
            </div>
        </dl>

        <div
            class="mt-10 grid gap-x-14 gap-y-6 lg:grid-cols-[15rem_minmax(0,1fr)]"
        >
            <GrammarToc
                v-if="grammar.sections.length > 1"
                :sections="grammar.sections"
            />
            <div class="min-w-0 space-y-16 lg:col-start-2">
                <div v-if="diagramsBySection.top" class="space-y-6">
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
                    class="scroll-mt-28"
                >
                    <h2
                        class="flex items-start gap-3 text-2xl font-bold text-balance"
                    >
                        <span
                            class="grid size-8 shrink-0 place-items-center rounded-xl bg-primary text-sm text-primary-foreground"
                            aria-hidden="true"
                            >{{ section.position }}</span
                        >
                        <span
                            ><span class="sr-only"
                                >{{ section.position }}. </span
                            >{{ section.heading }}</span
                        >
                    </h2>

                    <!-- Server-rendered by SafeMarkdown: raw HTML escaped, unsafe links removed. -->
                    <!-- eslint-disable-next-line vue/no-v-html -->
                    <div
                        v-if="section.html"
                        class="content-prose mt-4 max-w-[68ch] text-lg"
                        v-html="section.html"
                    />

                    <div
                        v-if="
                            section.key === 'formation' &&
                            grammar.formation_rules.length > 0
                        "
                        class="mt-6 overflow-x-auto rounded-2xl border bg-card shadow-sm"
                    >
                        <table class="w-full text-left">
                            <thead
                                class="bg-secondary text-secondary-foreground"
                            >
                                <tr>
                                    <th class="px-5 py-3 font-bold">Đi với</th>
                                    <th class="px-5 py-3 font-bold">
                                        Cấu trúc
                                    </th>
                                    <th class="px-5 py-3 font-bold">Ví dụ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr
                                    v-for="rule in grammar.formation_rules"
                                    :key="rule.input_form + rule.pattern"
                                    class="[&>td]:align-baseline"
                                >
                                    <td class="px-5 py-4 font-semibold">
                                        {{ rule.input_label }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <JaText
                                            :text="rule.pattern"
                                            class="text-xl font-bold text-primary"
                                        />
                                        <JaText
                                            v-if="rule.note_vi"
                                            :text="rule.note_vi"
                                            as="p"
                                            lang="vi"
                                            class="mt-1 text-sm text-muted-foreground"
                                        />
                                    </td>
                                    <td class="px-5 py-4">
                                        <JaText
                                            v-if="rule.example_ja"
                                            :text="rule.example_ja"
                                            class="text-xl leading-loose"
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
                                'rounded-2xl border-2 p-5',
                                roleStyles[component.role],
                            ]"
                        >
                            <p
                                class="flex items-baseline justify-between gap-2"
                            >
                                <JaText
                                    :text="component.text_ja"
                                    class="text-2xl font-bold"
                                />
                                <span class="shrink-0 text-sm font-semibold">{{
                                    component.role_label
                                }}</span>
                            </p>
                            <JaText
                                :text="component.meaning_vi"
                                as="p"
                                lang="vi"
                                class="mt-2 font-bold"
                            />
                            <JaText
                                v-if="component.explanation_vi"
                                :text="component.explanation_vi"
                                as="p"
                                lang="vi"
                                class="mt-1"
                            />
                        </li>
                    </ul>

                    <ul
                        v-if="
                            section.key === 'mistakes' &&
                            grammar.mistakes.length > 0
                        "
                        class="mt-6 space-y-5"
                    >
                        <li
                            v-for="mistake in grammar.mistakes"
                            :key="mistake.wrong_ja"
                            class="overflow-hidden rounded-2xl border bg-card shadow-sm"
                        >
                            <div class="grid md:grid-cols-2">
                                <div class="bg-destructive/8 px-5 py-4">
                                    <p
                                        class="flex items-center gap-1.5 text-sm font-bold text-destructive-foreground"
                                    >
                                        <X class="size-4" aria-hidden="true" />
                                        Sai
                                    </p>
                                    <JaText
                                        :text="mistake.wrong_ja"
                                        as="p"
                                        class="mt-1 text-xl leading-loose"
                                    />
                                </div>
                                <div class="bg-success/10 px-5 py-4">
                                    <p
                                        class="flex items-center gap-1.5 text-sm font-bold text-success"
                                    >
                                        <Check
                                            class="size-4"
                                            aria-hidden="true"
                                        />
                                        Đúng
                                    </p>
                                    <JaText
                                        :text="mistake.correct_ja"
                                        as="p"
                                        class="mt-1 text-xl leading-loose font-bold"
                                    />
                                </div>
                            </div>
                            <JaText
                                :text="mistake.explanation_vi"
                                as="p"
                                lang="vi"
                                class="px-5 py-4 leading-relaxed"
                            />
                        </li>
                    </ul>

                    <div
                        v-if="diagramsBySection[section.key]"
                        class="mt-6 space-y-6"
                    >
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
                                class="flex items-center gap-2 rounded-xl border bg-card p-4 text-sm font-semibold hover:border-primary"
                            >
                                <Scale
                                    class="size-4 text-primary"
                                    aria-hidden="true"
                                />
                                Xem bảng so sánh: {{ comparison.title_vi }}
                            </Link>
                        </li>
                    </ul>

                    <ExerciseLinks
                        v-if="
                            section.key === 'practice' && exercises.length > 0
                        "
                        :items="exercises"
                        class="mt-4"
                    />

                    <!-- Examples follow "how is it formed", once learners know the pattern. -->
                    <div
                        v-if="
                            section.key === 'formation' &&
                            grammar.examples.length > 0
                        "
                        class="mt-10"
                    >
                        <h3 class="text-xl font-bold">Ví dụ</h3>
                        <ol
                            class="mt-4 divide-y rounded-2xl border bg-card shadow-sm"
                        >
                            <li
                                v-for="(example, index) in grammar.examples"
                                :key="index"
                                class="px-5 py-4"
                            >
                                <ExampleSentence :example="example" split />
                            </li>
                        </ol>
                    </div>
                </section>

                <section v-if="!hasPracticeStep && exercises.length > 0">
                    <h2 class="text-2xl font-bold">Bài tập</h2>
                    <ExerciseLinks :items="exercises" class="mt-3" />
                </section>

                <section v-if="grammar.related.length > 0">
                    <h2 class="text-2xl font-bold">Ngữ pháp liên quan</h2>
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        <li v-for="item in grammar.related" :key="item.slug">
                            <Link
                                :href="item.url"
                                class="flex h-full flex-wrap items-baseline gap-x-3 gap-y-1 rounded-2xl border bg-card p-5 transition-colors hover:border-primary"
                            >
                                <JaText
                                    :text="item.structure_ja"
                                    class="w-full text-xl font-bold text-primary"
                                />
                                <span class="font-semibold">{{
                                    item.meaning_vi
                                }}</span>
                                <span
                                    v-if="item.relation"
                                    class="ml-auto rounded-full bg-secondary px-2 py-0.5 text-sm text-secondary-foreground"
                                    >{{
                                        relationLabels[item.relation] ??
                                        item.relation
                                    }}</span
                                >
                            </Link>
                        </li>
                    </ul>
                </section>

                <footer
                    v-if="grammar.references.length > 0"
                    class="border-t pt-4 text-sm text-muted-foreground"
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
            </div>
        </div>
    </article>
</template>
