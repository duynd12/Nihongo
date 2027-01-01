<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft, Save } from '@lucide/vue';
import { computed } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import RevisionHistory from '@/components/admin/RevisionHistory.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import WorkflowPanel from '@/components/admin/WorkflowPanel.vue';
import ComparisonFields from '@/components/admin/editors/ComparisonFields.vue';
import type { ComparisonForm } from '@/components/admin/editors/ComparisonFields.vue';
import ExerciseFields from '@/components/admin/editors/ExerciseFields.vue';
import type { ExerciseForm } from '@/components/admin/editors/ExerciseFields.vue';
import GrammarFields from '@/components/admin/editors/GrammarFields.vue';
import type { GrammarForm } from '@/components/admin/editors/GrammarFields.vue';
import KanjiFields from '@/components/admin/editors/KanjiFields.vue';
import type { KanjiForm } from '@/components/admin/editors/KanjiFields.vue';
import LessonFields from '@/components/admin/editors/LessonFields.vue';
import type { LessonForm } from '@/components/admin/editors/LessonFields.vue';
import VocabularyFields from '@/components/admin/editors/VocabularyFields.vue';
import type { VocabularyForm } from '@/components/admin/editors/VocabularyFields.vue';
import contentRoutes from '@/routes/admin/content';
import type { EditorProps } from '@/types/admin';

const props = defineProps<EditorProps>();
const page = usePage();

// The form is the snapshot itself: the server validates and stores exactly this shape.
// Snapshot shapes differ per content type, so the form is typed loosely here and
// through GrammarForm / LessonForm / VocabularyForm in each editor component.
// eslint-disable-next-line @typescript-eslint/no-explicit-any
type LooseForm = Record<string, any>;
const form = useForm<LooseForm>({
    // Props are reactive proxies (structuredClone rejects them); snapshots are plain JSON.
    ...JSON.parse(JSON.stringify(props.snapshot)),
    change_summary: '',
});

const isNew = computed(() => props.content === null);
const errors = computed(() => form.errors as Record<string, string>);
const workflowError = computed(
    () => (page.props.errors as Record<string, string> | undefined)?.workflow,
);

const heading = computed(() => {
    const data = form.data();

    return isNew.value
        ? `Thêm ${props.type.label.toLowerCase()}`
        : String(
              data.structure_ja ??
                  data.title_vi ??
                  data.character ??
                  data.kanji ??
                  data.hiragana ??
                  data.katakana ??
                  '',
          );
});

function save(): void {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.change_summary = '';
            form.defaults();
        },
    };

    if (props.content === null) {
        form.post(contentRoutes.store(props.type.value).url, options);
    } else {
        form.put(
            contentRoutes.update({
                type: props.type.value,
                id: props.content.id,
            }).url,
            options,
        );
    }
}

// Typed views of the same reactive form for each editor.
const grammar = form as unknown as GrammarForm;
const lesson = form as unknown as LessonForm;
const vocabulary = form as unknown as VocabularyForm;
const comparison = form as unknown as ComparisonForm;
const exercise = form as unknown as ExerciseForm;
const kanji = form as unknown as KanjiForm;
</script>

<template>
    <Head :title="`${heading} – CMS`" />

    <form
        class="mx-auto grid w-full max-w-7xl gap-6 p-4 md:p-6"
        novalidate
        @submit.prevent="save"
    >
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <Link
                    :href="contentRoutes.index(type.value).url"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    {{ type.label }}
                </Link>
                <h1 class="mt-1 truncate font-ja text-2xl font-bold">
                    {{ heading || 'Chưa đặt tên' }}
                </h1>
                <p
                    v-if="content"
                    class="mt-1 flex items-center gap-2 text-sm text-muted-foreground"
                >
                    Trang công khai:
                    <StatusBadge
                        :status="content.status"
                        :label="content.status_label"
                    />
                </p>
            </div>
            <div v-if="can.update" class="flex flex-wrap items-end gap-3">
                <FormField
                    id="change-summary"
                    label="Ghi chú thay đổi"
                    :error="errors.change_summary"
                >
                    <input
                        id="change-summary"
                        v-model="form.change_summary"
                        class="field-control w-64"
                        placeholder="Ví dụ: sửa ví dụ 2"
                        maxlength="500"
                    />
                </FormField>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90 disabled:opacity-50"
                >
                    <Save class="size-4" aria-hidden="true" />
                    {{ isNew ? 'Tạo bản nháp' : 'Lưu bản nháp' }}
                </button>
            </div>
        </header>

        <p
            v-if="Object.keys(errors).length > 0"
            role="alert"
            class="rounded-xl border border-destructive/30 bg-destructive/5 p-3 text-sm font-semibold text-destructive"
        >
            Chưa lưu được: có {{ Object.keys(errors).length }} chỗ cần sửa (đánh
            dấu đỏ bên dưới).
        </p>

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <fieldset :disabled="!can.update" class="min-w-0">
                <GrammarFields
                    v-if="type.value === 'grammar'"
                    :model-value="grammar"
                    :options="options"
                    :errors="errors"
                />
                <LessonFields
                    v-else-if="type.value === 'lesson'"
                    :model-value="lesson"
                    :options="options"
                    :errors="errors"
                />
                <ComparisonFields
                    v-else-if="type.value === 'comparison'"
                    :model-value="comparison"
                    :options="options"
                    :errors="errors"
                />
                <ExerciseFields
                    v-else-if="type.value === 'exercise'"
                    :model-value="exercise"
                    :options="options"
                    :errors="errors"
                />
                <KanjiFields
                    v-else-if="type.value === 'kanji'"
                    :model-value="kanji"
                    :options="options"
                    :errors="errors"
                />
                <VocabularyFields
                    v-else
                    :model-value="vocabulary"
                    :options="options"
                    :errors="errors"
                />
            </fieldset>

            <div class="grid gap-6 lg:sticky lg:top-4">
                <WorkflowPanel
                    v-if="content"
                    :type="type"
                    :content="content"
                    :revision="revision"
                    :can="can"
                    :dirty="form.isDirty"
                    :workflow-error="workflowError"
                />
                <p
                    v-else
                    class="rounded-2xl border bg-card p-5 text-sm text-muted-foreground"
                >
                    Nội dung mới được lưu dưới dạng
                    <b class="text-foreground">bản nháp ẩn</b>. Chỉ hiện với
                    người học sau khi được duyệt và xuất bản.
                </p>
                <RevisionHistory
                    v-if="content"
                    :entries="history"
                    :type="type.value"
                    :content-id="content.id"
                />
            </div>
        </div>
    </form>
</template>
