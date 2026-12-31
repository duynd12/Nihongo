<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import DiagramHost from '@/diagrams/components/DiagramHost.vue';
import type { DiagramPayload } from '@/diagrams/types';
import { validateDiagram } from '@/diagrams/validate';
import type { Option } from '@/types/admin';

export type DiagramRow = {
    type: string;
    title_vi: string | null;
    caption_vi: string | null;
    definition: unknown;
};

/**
 * Edits one diagram as JSON. It is checked with the same schema and rules the
 * server uses (validate.ts ↔ DiagramValidator), and a valid diagram is previewed
 * with the real renderer, so editors see exactly what learners will see.
 */
const props = defineProps<{
    idPrefix: string;
    types: Option[];
    errors: Record<string, string>;
}>();

const row = defineModel<DiagramRow>({ required: true });

const text = ref(JSON.stringify(row.value.definition ?? {}, null, 2));
const parseError = ref<string | null>(null);

watch(text, (value) => {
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

const serverError = computed(() =>
    Object.entries(props.errors)
        .filter(([key]) => key.startsWith(props.idPrefix.replaceAll('-', '.')))
        .map(([, message]) => message),
);
</script>

<template>
    <div class="grid gap-4">
        <div class="grid gap-4 md:grid-cols-3">
            <FormField :id="`${idPrefix}-type`" label="Loại sơ đồ" required>
                <select
                    :id="`${idPrefix}-type`"
                    v-model="row.type"
                    class="field-control"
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
        </div>
        <FormField :id="`${idPrefix}-caption`" label="Chú thích">
            <input
                :id="`${idPrefix}-caption`"
                v-model="row.caption_vi"
                class="field-control"
            />
        </FormField>

        <FormField
            :id="`${idPrefix}-definition`"
            label="Định nghĩa (JSON)"
            hint="Chỉ ghi ý nghĩa: ai làm, ai nhận, trợ từ… Vị trí trên màn hình do hệ thống tự sắp xếp."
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
            v-if="parseError || problems.length > 0 || serverError.length > 0"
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
                    :key="problem.path + problem.code"
                >
                    <code class="font-semibold">{{ problem.path || '/' }}</code>
                    — {{ problem.message }}
                </li>
                <li v-for="message in serverError" :key="message">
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
