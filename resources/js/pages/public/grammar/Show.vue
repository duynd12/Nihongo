<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, Scale, X } from '@lucide/vue';
import { computed } from 'vue';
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

const relationLabels: Record<string, string> = {
    related: 'Liên quan',
    prerequisite: 'Cần học trước',
    contrast: 'Dễ nhầm lẫn',
};
</script>

<template>
    <SeoHead :seo="seo" />

    <article class="max-w-3xl">
        <header
            class="-mx-4 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8 md:py-9"
        >
            <p class="flex flex-wrap gap-2 text-sm font-semibold text-primary">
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
            <h1
                class="mt-3 text-3xl font-bold tracking-tight text-primary md:text-4xl"
            >
                <JaText :text="grammar.structure_ja" />
            </h1>
            <p class="mt-3 text-xl font-bold md:text-2xl">
                {{ grammar.meaning_vi }}
            </p>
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
            class="mt-6 grid gap-4 rounded-2xl border bg-card p-5 text-sm shadow-sm sm:grid-cols-3"
        >
            <div v-if="grammar.literal_meaning_vi">
                <dt class="font-bold text-primary">Nghĩa đen</dt>
                <dd class="mt-1">
                    {{ grammar.literal_meaning_vi }}
                </dd>
            </div>
            <div v-if="grammar.function_vi">
                <dt class="font-bold text-primary">Chức năng ngữ pháp</dt>
                <dd class="mt-1">
                    {{ grammar.function_vi }}
                </dd>
            </div>
            <div v-if="grammar.speaker_perspective_vi">
                <dt class="font-bold text-primary">Góc nhìn người nói</dt>
                <dd class="mt-1">
                    {{ grammar.speaker_perspective_vi }}
                </dd>
            </div>
        </dl>

        <nav
            v-if="grammar.sections.length > 1"
            aria-label="Mục lục"
            class="mt-6 rounded-2xl border bg-card p-5 text-sm"
        >
            <p class="font-bold">Nội dung bài</p>
            <ol class="mt-3 grid gap-1.5 sm:grid-cols-2">
                <li v-for="section in grammar.sections" :key="section.key">
                    <a
                        :href="`#${section.key}`"
                        class="flex items-center gap-2 text-muted-foreground hover:text-primary"
                        ><span
                            class="grid size-6 shrink-0 place-items-center rounded-full bg-secondary text-sm font-bold text-secondary-foreground"
                            >{{ section.position }}</span
                        >{{ section.heading }}</a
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
            <h2 class="flex items-center gap-3 text-xl font-bold">
                <span
                    class="grid size-8 shrink-0 place-items-center rounded-xl bg-primary text-sm text-primary-foreground"
                    aria-hidden="true"
                    >{{ section.position }}</span
                >
                <span
                    ><span class="sr-only">{{ section.position }}. </span
                    >{{ section.heading }}</span
                >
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
                <table
                    class="w-full border-collapse overflow-hidden rounded-xl text-base"
                >
                    <thead>
                        <tr class="text-left">
                            <th class="border bg-secondary px-3 py-2 font-bold">
                                Đi với
                            </th>
                            <th class="border bg-secondary px-3 py-2 font-bold">
                                Cấu trúc
                            </th>
                            <th class="border bg-secondary px-3 py-2 font-bold">
                                Ví dụ
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="rule in grammar.formation_rules"
                            :key="rule.input_form + rule.pattern"
                        >
                            <td class="border px-3 py-2 font-semibold">
                                {{ rule.input_label }}
                            </td>
                            <td class="border px-3 py-2">
                                <JaText
                                    :text="rule.pattern"
                                    class="font-bold text-primary"
                                />
                                <p
                                    v-if="rule.note_vi"
                                    class="mt-1 text-sm text-muted-foreground"
                                >
                                    {{ rule.note_vi }}
                                </p>
                            </td>
                            <td class="border px-3 py-2">
                                <JaText
                                    v-if="rule.example_ja"
                                    :text="rule.example_ja"
                                    class="text-lg leading-loose"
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
                        'rounded-xl border p-4',
                        roleStyles[component.role],
                    ]"
                >
                    <p class="flex items-baseline justify-between gap-2">
                        <JaText
                            :text="component.text_ja"
                            class="text-lg font-bold"
                        />
                        <span class="text-sm font-semibold">{{
                            component.role_label
                        }}</span>
                    </p>
                    <p class="mt-1 text-sm font-bold">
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
                    class="rounded-2xl border bg-card p-4 shadow-sm"
                >
                    <p class="flex items-start gap-2">
                        <X
                            class="mt-1 size-4 shrink-0 text-destructive"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Sai:</span>
                        <JaText
                            :text="mistake.wrong_ja"
                            class="text-destructive/80 line-through"
                        />
                    </p>
                    <p class="mt-1 flex items-start gap-2">
                        <Check
                            class="mt-1 size-4 shrink-0 text-success"
                            aria-hidden="true"
                        />
                        <span class="sr-only">Đúng:</span>
                        <JaText
                            :text="mistake.correct_ja"
                            class="font-bold text-success"
                        />
                    </p>
                    <p
                        class="mt-3 rounded-lg bg-highlight-soft/40 px-3 py-2 text-sm"
                    >
                        {{ mistake.explanation_vi }}
                    </p>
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
                        class="flex items-center gap-2 rounded-xl border bg-card p-4 text-sm font-semibold hover:border-primary"
                    >
                        <Scale class="size-4 text-primary" aria-hidden="true" />
                        Xem bảng so sánh: {{ comparison.title_vi }}
                    </Link>
                </li>
            </ul>

            <ExerciseLinks
                v-if="section.key === 'practice' && exercises.length > 0"
                :items="exercises"
                class="mt-4"
            />

            <!-- Examples follow "how is it formed", once learners know the pattern. -->
            <div
                v-if="
                    section.key === 'formation' && grammar.examples.length > 0
                "
                class="mt-6"
            >
                <h3 class="text-lg font-bold">Ví dụ</h3>
                <ol class="mt-3 space-y-4">
                    <li
                        v-for="(example, index) in grammar.examples"
                        :key="index"
                        class="rounded-2xl border border-l-4 border-l-primary bg-card p-4 shadow-sm"
                    >
                        <ExampleSentence :example="example" />
                    </li>
                </ol>
            </div>
        </section>

        <section v-if="!hasPracticeStep && exercises.length > 0" class="mt-10">
            <h2 class="text-xl font-bold">Bài tập</h2>
            <ExerciseLinks :items="exercises" class="mt-3" />
        </section>

        <section v-if="grammar.related.length > 0" class="mt-10">
            <h2 class="text-xl font-bold">Ngữ pháp liên quan</h2>
            <ul class="mt-3 space-y-2">
                <li v-for="item in grammar.related" :key="item.slug">
                    <Link
                        :href="item.url"
                        class="flex flex-wrap items-baseline gap-x-3 rounded-xl border bg-card p-4 hover:border-primary"
                    >
                        <JaText
                            :text="item.structure_ja"
                            class="font-bold text-primary"
                        />
                        <span class="text-sm font-semibold">{{
                            item.meaning_vi
                        }}</span>
                        <span
                            v-if="item.relation"
                            class="ml-auto rounded-full bg-secondary px-2 py-0.5 text-sm text-secondary-foreground"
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
            class="mt-10 border-t pt-4 text-sm text-muted-foreground"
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
