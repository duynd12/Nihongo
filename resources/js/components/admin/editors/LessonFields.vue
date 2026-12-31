<script setup lang="ts">
import FormField from '@/components/admin/FormField.vue';
import JaInput from '@/components/admin/JaInput.vue';
import type {
    EditorOptions,
    FieldErrors,
} from '@/components/admin/editors/types';

export type LessonForm = {
    level_id: number | null;
    number: number | null;
    slug: string | null;
    title_ja: string | null;
    title_vi: string | null;
    summary_vi: string | null;
    sort_order: number | null;
    seo_title: string | null;
    seo_description: string | null;
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<LessonForm>({ required: true });
const err = (key: string) => props.errors[key];
</script>

<template>
    <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
        <h2 class="text-lg font-bold">Thông tin bài học</h2>
        <div class="grid gap-4 md:grid-cols-3">
            <FormField
                id="l-level"
                label="Cấp độ"
                :error="err('level_id')"
                required
            >
                <select
                    id="l-level"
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
                id="l-number"
                label="Số bài"
                :error="err('number')"
                required
            >
                <input
                    id="l-number"
                    v-model.number="form.number"
                    type="number"
                    min="1"
                    class="field-control"
                />
            </FormField>
            <FormField
                id="l-slug"
                label="Đường dẫn (slug)"
                hint="Ví dụ: n5-bai-24"
                :error="err('slug')"
                required
            >
                <input
                    id="l-slug"
                    v-model="form.slug"
                    class="field-control font-mono"
                />
            </FormField>
        </div>
        <FormField
            id="l-title"
            label="Tên bài (tiếng Việt)"
            :error="err('title_vi')"
            required
        >
            <input
                id="l-title"
                v-model="form.title_vi"
                class="field-control"
                maxlength="255"
            />
        </FormField>
        <FormField
            id="l-title-ja"
            label="Tên bài (tiếng Nhật)"
            :error="err('title_ja')"
        >
            <template #default="{ describedby, invalid }">
                <JaInput
                    id="l-title-ja"
                    v-model="form.title_ja"
                    :describedby="describedby"
                    :invalid="invalid"
                    :maxlength="255"
                />
            </template>
        </FormField>
        <FormField
            id="l-summary"
            label="Tóm tắt"
            :error="err('summary_vi')"
            required
        >
            <textarea
                id="l-summary"
                v-model="form.summary_vi"
                rows="3"
                maxlength="500"
                class="field-control"
            />
        </FormField>
        <div class="grid gap-4 md:grid-cols-3">
            <FormField
                id="l-seo-title"
                label="Tiêu đề SEO"
                :error="err('seo_title')"
            >
                <input
                    id="l-seo-title"
                    v-model="form.seo_title"
                    class="field-control"
                />
            </FormField>
            <FormField
                id="l-seo-desc"
                label="Mô tả SEO"
                :error="err('seo_description')"
            >
                <input
                    id="l-seo-desc"
                    v-model="form.seo_description"
                    class="field-control"
                />
            </FormField>
            <FormField id="l-sort" label="Thứ tự" :error="err('sort_order')">
                <input
                    id="l-sort"
                    v-model.number="form.sort_order"
                    type="number"
                    min="0"
                    class="field-control"
                />
            </FormField>
        </div>
    </section>
</template>
