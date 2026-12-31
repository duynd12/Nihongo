<script setup lang="ts">
import { ArrowDown, ArrowUp, Plus, X } from '@lucide/vue';
import { computed, reactive, ref, watch } from 'vue';
import DiagramEditor from '@/components/admin/DiagramEditor.vue';
import type { DiagramRow } from '@/components/admin/DiagramEditor.vue';
import FormField from '@/components/admin/FormField.vue';
import type {
    EditorOptions,
    FieldErrors,
} from '@/components/admin/editors/types';

export type ComparisonForm = {
    level_id: number | null;
    slug: string | null;
    title_vi: string | null;
    summary_vi: string | null;
    body_md: string | null;
    sort_order: number | null;
    seo_title: string | null;
    seo_description: string | null;
    grammar_point_ids: number[];
    definition: unknown;
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<ComparisonForm>({ required: true });
const err = (key: string) => props.errors[key];

form.value.grammar_point_ids ??= [];

const grammar = computed(() => props.options.grammar ?? []);
const byId = (id: number) => grammar.value.find((g) => g.value === id);
const available = computed(() =>
    grammar.value.filter(
        (g) => !form.value.grammar_point_ids.includes(Number(g.value)),
    ),
);
const picked = ref<number | null>(null);

function add(): void {
    if (picked.value !== null && form.value.grammar_point_ids.length < 4) {
        form.value.grammar_point_ids.push(picked.value);
        picked.value = null;
    }
}

function move(index: number, by: -1 | 1): void {
    const ids = form.value.grammar_point_ids;
    [ids[index], ids[index + by]] = [ids[index + by], ids[index]];
}

// The comparison page has exactly one diagram, stored as the page's own definition.
const diagram = reactive<DiagramRow>({
    type: 'comparison',
    title_vi: null,
    caption_vi: null,
    definition: form.value.definition,
});
watch(
    () => diagram.definition,
    (value) => (form.value.definition = value),
    { deep: true },
);

const slugs = computed(() =>
    form.value.grammar_point_ids
        .map((id) => byId(id)?.slug)
        .filter((slug): slug is string => typeof slug === 'string'),
);
</script>

<template>
    <div class="grid gap-6">
        <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Thông tin trang so sánh</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <FormField
                    id="c-level"
                    label="Cấp độ"
                    :error="err('level_id')"
                    required
                >
                    <select
                        id="c-level"
                        v-model="form.level_id"
                        class="field-control"
                    >
                        <option :value="null" disabled>Chọn cấp độ</option>
                        <option
                            v-for="l in options.levels"
                            :key="l.value"
                            :value="l.value"
                        >
                            {{ l.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="c-slug"
                    label="Đường dẫn (slug)"
                    hint="Ví dụ: tekureru-vs-temorau"
                    :error="err('slug')"
                    required
                >
                    <input
                        id="c-slug"
                        v-model="form.slug"
                        class="field-control font-mono"
                    />
                </FormField>
            </div>
            <FormField
                id="c-title"
                label="Tiêu đề"
                :error="err('title_vi')"
                required
            >
                <input
                    id="c-title"
                    v-model="form.title_vi"
                    class="field-control"
                    maxlength="255"
                />
            </FormField>
            <FormField
                id="c-summary"
                label="Tóm tắt"
                hint="Một câu nói rõ khác nhau ở đâu."
                :error="err('summary_vi')"
                required
            >
                <textarea
                    id="c-summary"
                    v-model="form.summary_vi"
                    rows="2"
                    maxlength="500"
                    class="field-control"
                />
            </FormField>
            <FormField
                id="c-body"
                label="Giải thích thêm (Markdown)"
                :error="err('body_md')"
            >
                <textarea
                    id="c-body"
                    v-model="form.body_md"
                    rows="6"
                    class="field-control"
                />
            </FormField>
            <div class="grid gap-4 md:grid-cols-2">
                <FormField
                    id="c-seo-title"
                    label="Tiêu đề SEO"
                    :error="err('seo_title')"
                >
                    <input
                        id="c-seo-title"
                        v-model="form.seo_title"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="c-seo-desc"
                    label="Mô tả SEO"
                    :error="err('seo_description')"
                >
                    <input
                        id="c-seo-desc"
                        v-model="form.seo_description"
                        class="field-control"
                    />
                </FormField>
            </div>
        </section>

        <section class="grid gap-3 rounded-2xl border bg-card p-5 shadow-sm">
            <div>
                <h2 class="text-lg font-bold">Các mẫu ngữ pháp được so sánh</h2>
                <p class="text-sm text-muted-foreground">
                    Chọn <b class="text-foreground">2–4 mẫu</b>, theo thứ tự
                    cột. Trang chỉ hiện với người học khi
                    <b class="text-foreground">mọi mẫu đã được xuất bản</b>.
                </p>
            </div>
            <ol class="grid gap-2">
                <li
                    v-for="(id, index) in form.grammar_point_ids"
                    :key="id"
                    class="flex items-center gap-2 rounded-lg border bg-secondary/30 px-3 py-2 text-sm"
                >
                    <span class="font-bold text-primary">{{ index + 1 }}.</span>
                    <span class="min-w-0 flex-1 truncate font-semibold">
                        {{ byId(id)?.label ?? `#${id}` }}
                    </span>
                    <code
                        class="hidden text-xs text-muted-foreground sm:inline"
                    >
                        {{ byId(id)?.slug }}
                    </code>
                    <button
                        type="button"
                        class="rounded p-1 hover:bg-muted disabled:opacity-30"
                        :disabled="index === 0"
                        aria-label="Đưa lên"
                        @click="move(index, -1)"
                    >
                        <ArrowUp class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-1 hover:bg-muted disabled:opacity-30"
                        :disabled="index === form.grammar_point_ids.length - 1"
                        aria-label="Đưa xuống"
                        @click="move(index, 1)"
                    >
                        <ArrowDown class="size-4" />
                    </button>
                    <button
                        type="button"
                        class="rounded p-1 text-destructive hover:bg-destructive/10"
                        aria-label="Bỏ mẫu này"
                        @click="form.grammar_point_ids.splice(index, 1)"
                    >
                        <X class="size-4" />
                    </button>
                </li>
            </ol>
            <div
                v-if="form.grammar_point_ids.length < 4"
                class="flex flex-wrap gap-2"
            >
                <label for="c-add-grammar" class="sr-only">Thêm mẫu</label>
                <select
                    id="c-add-grammar"
                    v-model="picked"
                    class="field-control min-w-0 flex-1"
                >
                    <option :value="null" disabled>Chọn mẫu ngữ pháp…</option>
                    <option
                        v-for="g in available"
                        :key="g.value"
                        :value="g.value"
                    >
                        {{ g.label }}
                    </option>
                </select>
                <button
                    type="button"
                    class="inline-flex items-center gap-1 rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-primary-foreground disabled:opacity-50"
                    :disabled="picked === null"
                    @click="add"
                >
                    <Plus class="size-4" /> Thêm
                </button>
            </div>
            <p
                v-if="err('grammar_point_ids')"
                class="text-sm font-semibold text-destructive"
            >
                {{ err('grammar_point_ids') }}
            </p>
        </section>

        <section class="grid gap-3 rounded-2xl border bg-card p-5 shadow-sm">
            <div>
                <h2 class="text-lg font-bold">Bảng so sánh</h2>
                <p class="text-sm text-muted-foreground">
                    Mỗi cột có thể liên kết tới trang ngữ pháp qua
                    <b class="text-foreground">grammar_slug</b>, và slug đó phải
                    thuộc các mẫu đã chọn ở trên:
                    <code
                        v-for="slug in slugs"
                        :key="slug"
                        class="mx-0.5 rounded bg-muted px-1 font-semibold text-foreground"
                        >{{ slug }}</code
                    >
                </p>
            </div>
            <DiagramEditor
                v-model="diagram"
                id-prefix="definition"
                :types="options.diagram_types ?? []"
                :errors="errors"
                fixed-type
                :show-meta="false"
            />
        </section>
    </div>
</template>
