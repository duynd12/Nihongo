<script setup lang="ts">
import { Braces, ListTree, RotateCcw } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import SchemaField from '@/components/admin/schema/SchemaField.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import { diagramErrorText } from '@/diagrams/messages';
import { emptyValue, rootNode } from '@/diagrams/schemaForm';
import type { DiagramPayload } from '@/diagrams/types';
import { isDiagramType, validateDiagram } from '@/diagrams/validate';
import type { Option } from '@/types/admin';

export type DiagramRow = {
    type: string;
    title_vi: string | null;
    caption_vi: string | null;
    definition: unknown;
};

/**
 * Edits one diagram with a form generated from its JSON Schema, or as raw JSON.
 * Either way it is checked with the same schema and rules the server uses
 * (validate.ts ↔ DiagramValidator), and a valid diagram is previewed with the real
 * renderer, so editors see exactly what learners will see.
 */
const props = withDefaults(
    defineProps<{
        idPrefix: string;
        types: Option[];
        errors: Record<string, string>;
        /** Vietnamese names for enum values (component roles…). */
        enumLabels?: Record<string, string>;
        /** Comparison pages have exactly one diagram of a fixed type. */
        fixedType?: boolean;
        /** Comparison pages store only the definition: no title or caption. */
        showMeta?: boolean;
    }>(),
    { enumLabels: () => ({}), fixedType: false, showMeta: true },
);

const row = defineModel<DiagramRow>({ required: true });

const mode = ref<'form' | 'json'>('form');
const text = ref(JSON.stringify(row.value.definition ?? {}, null, 2));
const parseError = ref<string | null>(null);

const isEmpty = (value: unknown) =>
    value === null ||
    typeof value !== 'object' ||
    Object.keys(value as object).length === 0;

/** A valid skeleton for the current type, so the form starts with every required part. */
function skeleton(): void {
    if (isDiagramType(row.value.type)) {
        row.value.definition = emptyValue(rootNode(row.value.type));
        text.value = JSON.stringify(row.value.definition, null, 2);
    }
}

if (isEmpty(row.value.definition)) {
    skeleton();
}

watch(
    () => row.value.type,
    () => {
        if (
            isEmpty(row.value.definition) ||
            window.confirm('Đổi loại sơ đồ sẽ xoá nội dung hiện tại. Tiếp tục?')
        ) {
            skeleton();
        }
    },
);

function showJson(): void {
    text.value = JSON.stringify(row.value.definition ?? {}, null, 2);
    parseError.value = null;
    mode.value = 'json';
}

function resetDefinition(): void {
    if (window.confirm('Xoá toàn bộ nội dung sơ đồ và tạo lại khung trống?')) {
        skeleton();
    }
}

watch(text, (value) => {
    if (mode.value !== 'json') {
        return;
    }

    try {
        row.value.definition = JSON.parse(value);
        parseError.value = null;
    } catch (error) {
        parseError.value =
            error instanceof Error ? error.message : 'JSON không hợp lệ';
    }
});

const problems = computed(() =>
    parseError.value
        ? []
        : validateDiagram(row.value.type, row.value.definition),
);

/** Errors by JSON pointer, so the form shows each one next to its field. */
const errorsByPath = computed(() => {
    const map: Record<string, string[]> = {};
    for (const problem of problems.value) {
        (map[problem.path] ??= []).push(diagramErrorText(problem));
    }

    return map;
});

const typeLabel = computed(
    () => props.types.find((t) => t.value === row.value.type)?.label ?? '',
);

const preview = computed(
    () =>
        ({
            id: 0,
            type: row.value.type,
            type_label: typeLabel.value,
            title_vi: row.value.title_vi || 'Xem trước sơ đồ',
            caption_vi: row.value.caption_vi,
            definition: row.value.definition,
        }) as DiagramPayload,
);

const serverErrors = computed(() =>
    Object.entries(props.errors)
        .filter(([key]) => key.startsWith(props.idPrefix.replaceAll('-', '.')))
        .map(([, message]) => message),
);
</script>

<template>
    <div class="grid gap-4">
        <div v-if="showMeta" class="grid gap-4 md:grid-cols-3">
            <FormField :id="`${idPrefix}-type`" label="Loại sơ đồ" required>
                <select
                    :id="`${idPrefix}-type`"
                    v-model="row.type"
                    class="field-control"
                    :disabled="fixedType"
                >
                    <option v-for="t in types" :key="t.value" :value="t.value">
                        {{ t.label }}
                    </option>
                </select>
            </FormField>
            <FormField
                :id="`${idPrefix}-title`"
                label="Tiêu đề"
                class="md:col-span-2"
            >
                <input
                    :id="`${idPrefix}-title`"
                    v-model="row.title_vi"
                    class="field-control"
                    maxlength="255"
                />
            </FormField>
            <FormField
                :id="`${idPrefix}-caption`"
                label="Chú thích"
                class="md:col-span-3"
            >
                <input
                    :id="`${idPrefix}-caption`"
                    v-model="row.caption_vi"
                    class="field-control"
                />
            </FormField>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-sm font-bold">Nội dung sơ đồ</p>
            <div
                class="flex gap-1 rounded-lg bg-muted p-1 text-xs font-semibold"
                role="group"
                aria-label="Cách soạn sơ đồ"
            >
                <button
                    type="button"
                    :aria-pressed="mode === 'form'"
                    class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 aria-pressed:bg-card aria-pressed:text-primary aria-pressed:shadow-sm"
                    @click="mode = 'form'"
                >
                    <ListTree class="size-3.5" aria-hidden="true" /> Biểu mẫu
                </button>
                <button
                    type="button"
                    :aria-pressed="mode === 'json'"
                    class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 aria-pressed:bg-card aria-pressed:text-primary aria-pressed:shadow-sm"
                    @click="showJson"
                >
                    <Braces class="size-3.5" aria-hidden="true" /> JSON
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-muted-foreground hover:text-destructive"
                    @click="resetDefinition"
                >
                    <RotateCcw class="size-3.5" aria-hidden="true" /> Làm lại
                </button>
            </div>
        </div>
        <p class="-mt-2 text-xs text-muted-foreground">
            Chỉ ghi <b>ý nghĩa</b>: ai làm, ai nhận, trợ từ nào… Vị trí trên màn
            hình do hệ thống tự sắp xếp.
        </p>

        <div
            v-if="mode === 'form' && isDiagramType(row.type)"
            class="rounded-xl border bg-secondary/20 p-4"
        >
            <SchemaField
                v-model="row.definition"
                :node="rootNode(row.type)"
                path=""
                name="definition"
                :errors="errorsByPath"
                :enum-labels="enumLabels"
            />
        </div>
        <FormField
            v-else
            :id="`${idPrefix}-definition`"
            label="Định nghĩa (JSON)"
            required
        >
            <template #default="{ describedby }">
                <textarea
                    :id="`${idPrefix}-definition`"
                    v-model="text"
                    rows="14"
                    spellcheck="false"
                    class="field-control font-mono text-xs leading-relaxed"
                    :aria-invalid="parseError !== null || problems.length > 0"
                    :aria-describedby="describedby"
                />
            </template>
        </FormField>

        <div
            v-if="parseError || problems.length > 0 || serverErrors.length > 0"
            role="alert"
            class="rounded-xl border border-destructive/30 bg-destructive/5 p-4 text-sm"
        >
            <p class="font-bold text-destructive">
                Sơ đồ chưa hợp lệ nên sẽ không được hiển thị:
            </p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <li v-if="parseError">JSON sai cú pháp: {{ parseError }}</li>
                <li
                    v-for="problem in problems"
                    :key="problem.path + problem.message"
                >
                    <code class="font-semibold">{{ problem.path || '/' }}</code>
                    — {{ diagramErrorText(problem) }}
                </li>
                <li v-for="message in serverErrors" :key="message">
                    {{ message }}
                </li>
            </ul>
        </div>
        <div
            v-else
            class="rounded-xl border border-success/30 bg-success/5 p-4"
        >
            <p class="mb-3 text-sm font-bold text-success">
                Sơ đồ hợp lệ. Xem trước:
            </p>
            <DiagramHost :diagram="preview" />
        </div>
    </div>
</template>
