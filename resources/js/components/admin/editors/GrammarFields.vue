<script setup lang="ts">
import { computed } from 'vue';
import DiagramEditor from '@/components/admin/DiagramEditor.vue';
import type { DiagramRow } from '@/components/admin/DiagramEditor.vue';
import FormField from '@/components/admin/FormField.vue';
import JaInput from '@/components/admin/JaInput.vue';
import MediaPicker from '@/components/admin/MediaPicker.vue';
import RepeatableList from '@/components/admin/RepeatableList.vue';
import { blankRow } from '@/components/admin/editors/types';
import type {
    EditorOptions,
    FieldErrors,
} from '@/components/admin/editors/types';

type Row = Record<string, unknown>;

export type GrammarForm = {
    level_id: number | null;
    lesson_id: number | null;
    slug: string | null;
    title_vi: string | null;
    structure_ja: string | null;
    reading_hiragana: string | null;
    romaji: string | null;
    meaning_vi: string | null;
    literal_meaning_vi: string | null;
    function_vi: string | null;
    speaker_perspective_vi: string | null;
    sort_order: number | null;
    seo_title: string | null;
    seo_description: string | null;
    sections: Record<string, string | null>;
    formation_rules: Row[];
    components: Row[];
    examples: Row[];
    mistakes: Row[];
    references: Row[];
    diagrams: DiagramRow[];
    relations: Row[];
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<GrammarForm>({ required: true });

const lessons = computed(() =>
    (props.options.lessons ?? []).filter(
        (lesson) => lesson.level_id === form.value.level_id,
    ),
);

const err = (key: string) => props.errors[key];
const groupError = (prefix: string) =>
    Object.entries(props.errors).find(([key]) =>
        key.startsWith(`${prefix}.`),
    )?.[1];

/** Labels for enum values inside diagram forms (roles, subject side). */
const enumLabels = computed<Record<string, string>>(() => ({
    ...Object.fromEntries(
        (props.options.component_roles ?? []).map((o) => [
            String(o.value),
            o.label,
        ]),
    ),
    actor: 'Người làm hành động',
    receiver: 'Người nhận',
}));

const firstType = (name: string) =>
    String(props.options[name]?.[0]?.value ?? '');
</script>

<template>
    <div class="grid gap-8">
        <section
            aria-labelledby="g-basics"
            class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm"
        >
            <h2 id="g-basics" class="text-lg font-bold">Thông tin chính</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <FormField
                    id="g-structure"
                    label="Cấu trúc tiếng Nhật"
                    hint="Ví dụ: Vて あげます. Furigana: {漢字|かんじ}."
                    :error="err('structure_ja')"
                    required
                >
                    <template #default="{ describedby, invalid }">
                        <JaInput
                            id="g-structure"
                            v-model="form.structure_ja"
                            :describedby="describedby"
                            :invalid="invalid"
                            :maxlength="255"
                        />
                    </template>
                </FormField>
                <FormField
                    id="g-meaning"
                    label="Nghĩa tiếng Việt"
                    :error="err('meaning_vi')"
                    required
                >
                    <input
                        id="g-meaning"
                        v-model="form.meaning_vi"
                        class="field-control"
                        maxlength="255"
                    />
                </FormField>
                <FormField
                    id="g-title"
                    label="Tiêu đề trang"
                    :error="err('title_vi')"
                    required
                >
                    <input
                        id="g-title"
                        v-model="form.title_vi"
                        class="field-control"
                        maxlength="255"
                    />
                </FormField>
                <FormField
                    id="g-slug"
                    label="Đường dẫn (slug)"
                    hint="Chữ thường không dấu, nối bằng dấu gạch: vte-agemasu"
                    :error="err('slug')"
                    required
                >
                    <input
                        id="g-slug"
                        v-model="form.slug"
                        class="field-control font-mono"
                        maxlength="160"
                    />
                </FormField>
                <FormField
                    id="g-reading"
                    label="Cách đọc (hiragana)"
                    :error="err('reading_hiragana')"
                >
                    <input
                        id="g-reading"
                        v-model="form.reading_hiragana"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField id="g-romaji" label="Romaji" :error="err('romaji')">
                    <input
                        id="g-romaji"
                        v-model="form.romaji"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="g-level"
                    label="Cấp độ"
                    :error="err('level_id')"
                    required
                >
                    <select
                        id="g-level"
                        v-model="form.level_id"
                        class="field-control"
                        @change="form.lesson_id = null"
                    >
                        <option :value="null" disabled>Chọn cấp độ</option>
                        <option
                            v-for="level in options.levels"
                            :key="level.value"
                            :value="level.value"
                        >
                            {{ level.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="g-lesson"
                    label="Bài học"
                    :error="err('lesson_id')"
                >
                    <select
                        id="g-lesson"
                        v-model="form.lesson_id"
                        class="field-control"
                    >
                        <option :value="null">Không thuộc bài nào</option>
                        <option
                            v-for="lesson in lessons"
                            :key="lesson.value"
                            :value="lesson.value"
                        >
                            {{ lesson.label }}
                        </option>
                    </select>
                </FormField>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField
                    id="g-literal"
                    label="Nghĩa đen"
                    :error="err('literal_meaning_vi')"
                >
                    <textarea
                        id="g-literal"
                        v-model="form.literal_meaning_vi"
                        rows="3"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="g-function"
                    label="Chức năng ngữ pháp"
                    :error="err('function_vi')"
                >
                    <textarea
                        id="g-function"
                        v-model="form.function_vi"
                        rows="3"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="g-perspective"
                    label="Góc nhìn người nói"
                    :error="err('speaker_perspective_vi')"
                >
                    <textarea
                        id="g-perspective"
                        v-model="form.speaker_perspective_vi"
                        rows="3"
                        class="field-control"
                    />
                </FormField>
            </div>
        </section>

        <section
            aria-labelledby="g-sections"
            class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm"
        >
            <div>
                <h2 id="g-sections" class="text-lg font-bold">
                    9 bước giải thích
                </h2>
                <p class="text-sm text-muted-foreground">
                    Viết bằng Markdown. Dùng <code>**chữ đậm**</code> cho ý
                    chính. Mục có dấu
                    <span class="font-bold text-destructive">*</span> bắt buộc
                    trước khi xuất bản (mục 3, 4, 8 có thể thay bằng bảng bên
                    dưới).
                </p>
            </div>
            <FormField
                v-for="section in options.sections"
                :id="`g-section-${section.value}`"
                :key="section.value"
                :label="`${section.position}. ${section.label}`"
                :required="Boolean(section.required)"
                :error="err(`sections.${section.value}`)"
            >
                <textarea
                    :id="`g-section-${section.value}`"
                    v-model="form.sections[String(section.value)]"
                    rows="5"
                    class="field-control"
                />
            </FormField>
        </section>

        <section
            class="grid gap-8 rounded-2xl border bg-card p-5 shadow-sm"
            aria-label="Dữ liệu có cấu trúc"
        >
            <RepeatableList
                v-model="form.formation_rules"
                title="Cách tạo câu (mục 3)"
                add-label="Thêm quy tắc"
                :new-item="
                    () =>
                        blankRow(
                            ['input_form', 'pattern', 'example_ja', 'note_vi'],
                            {
                                input_form: firstType('formation_inputs'),
                            },
                        )
                "
                :error="groupError('formation_rules')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-2">
                        <FormField
                            :id="`fr-${index}-input`"
                            label="Đi với"
                            required
                        >
                            <select
                                :id="`fr-${index}-input`"
                                v-model="item.input_form"
                                class="field-control"
                            >
                                <option
                                    v-for="o in options.formation_inputs"
                                    :key="o.value"
                                    :value="o.value"
                                >
                                    {{ o.label }}
                                </option>
                            </select>
                        </FormField>
                        <FormField
                            :id="`fr-${index}-pattern`"
                            label="Cấu trúc"
                            :error="err(`formation_rules.${index}.pattern`)"
                            required
                        >
                            <JaInput
                                :id="`fr-${index}-pattern`"
                                v-model="item.pattern as string | null"
                                :maxlength="255"
                            />
                        </FormField>
                        <FormField
                            :id="`fr-${index}-example`"
                            label="Ví dụ"
                            :error="err(`formation_rules.${index}.example_ja`)"
                        >
                            <JaInput
                                :id="`fr-${index}-example`"
                                v-model="item.example_ja as string | null"
                                :maxlength="255"
                            />
                        </FormField>
                        <FormField :id="`fr-${index}-note`" label="Ghi chú">
                            <input
                                :id="`fr-${index}-note`"
                                v-model="item.note_vi"
                                class="field-control"
                            />
                        </FormField>
                    </div>
                </template>
            </RepeatableList>

            <RepeatableList
                v-model="form.components"
                title="Thành phần câu (mục 4)"
                add-label="Thêm thành phần"
                :new-item="
                    () =>
                        blankRow(
                            [
                                'text_ja',
                                'romaji',
                                'role',
                                'meaning_vi',
                                'explanation_vi',
                            ],
                            {
                                role: firstType('component_roles'),
                            },
                        )
                "
                :error="groupError('components')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-3">
                        <FormField
                            :id="`c-${index}-text`"
                            label="Tiếng Nhật"
                            :error="err(`components.${index}.text_ja`)"
                            required
                        >
                            <JaInput
                                :id="`c-${index}-text`"
                                v-model="item.text_ja as string | null"
                                :maxlength="255"
                            />
                        </FormField>
                        <FormField
                            :id="`c-${index}-role`"
                            label="Vai trò"
                            required
                        >
                            <select
                                :id="`c-${index}-role`"
                                v-model="item.role"
                                class="field-control"
                            >
                                <option
                                    v-for="o in options.component_roles"
                                    :key="o.value"
                                    :value="o.value"
                                >
                                    {{ o.label }}
                                </option>
                            </select>
                        </FormField>
                        <FormField
                            :id="`c-${index}-meaning`"
                            label="Nghĩa"
                            :error="err(`components.${index}.meaning_vi`)"
                            required
                        >
                            <input
                                :id="`c-${index}-meaning`"
                                v-model="item.meaning_vi"
                                class="field-control"
                            />
                        </FormField>
                        <FormField :id="`c-${index}-romaji`" label="Romaji">
                            <input
                                :id="`c-${index}-romaji`"
                                v-model="item.romaji"
                                class="field-control"
                            />
                        </FormField>
                        <FormField
                            :id="`c-${index}-explain`"
                            label="Giải thích"
                            class="md:col-span-2"
                        >
                            <input
                                :id="`c-${index}-explain`"
                                v-model="item.explanation_vi"
                                class="field-control"
                            />
                        </FormField>
                    </div>
                </template>
            </RepeatableList>

            <RepeatableList
                v-model="form.examples"
                title="Câu ví dụ"
                add-label="Thêm ví dụ"
                :new-item="
                    () =>
                        blankRow([
                            'sentence_ja',
                            'romaji',
                            'translation_vi',
                            'note_vi',
                            'audio_asset_id',
                        ])
                "
                :error="groupError('examples')"
                :max="30"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3">
                        <FormField
                            :id="`e-${index}-ja`"
                            label="Câu tiếng Nhật"
                            :error="err(`examples.${index}.sentence_ja`)"
                            required
                        >
                            <JaInput
                                :id="`e-${index}-ja`"
                                v-model="item.sentence_ja as string | null"
                                multiline
                            />
                        </FormField>
                        <div class="grid gap-3 md:grid-cols-2">
                            <FormField
                                :id="`e-${index}-vi`"
                                label="Dịch tiếng Việt"
                                :error="err(`examples.${index}.translation_vi`)"
                                required
                            >
                                <input
                                    :id="`e-${index}-vi`"
                                    v-model="item.translation_vi"
                                    class="field-control"
                                />
                            </FormField>
                            <FormField :id="`e-${index}-romaji`" label="Romaji">
                                <input
                                    :id="`e-${index}-romaji`"
                                    v-model="item.romaji"
                                    class="field-control"
                                />
                            </FormField>
                        </div>
                        <FormField :id="`e-${index}-note`" label="Ghi chú">
                            <input
                                :id="`e-${index}-note`"
                                v-model="item.note_vi"
                                class="field-control"
                            />
                        </FormField>
                        <MediaPicker
                            v-model="item.audio_asset_id as number | null"
                            kind="audio"
                            :id-prefix="`e-${index}-audio`"
                            label="Âm thanh câu ví dụ"
                        />
                    </div>
                </template>
            </RepeatableList>

            <RepeatableList
                v-model="form.mistakes"
                title="Lỗi hay gặp (mục 8)"
                add-label="Thêm lỗi"
                :new-item="
                    () => blankRow(['wrong_ja', 'correct_ja', 'explanation_vi'])
                "
                :error="groupError('mistakes')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-2">
                        <FormField
                            :id="`m-${index}-wrong`"
                            label="Câu sai"
                            :error="err(`mistakes.${index}.wrong_ja`)"
                            required
                        >
                            <JaInput
                                :id="`m-${index}-wrong`"
                                v-model="item.wrong_ja as string | null"
                            />
                        </FormField>
                        <FormField
                            :id="`m-${index}-correct`"
                            label="Câu đúng"
                            :error="err(`mistakes.${index}.correct_ja`)"
                            required
                        >
                            <JaInput
                                :id="`m-${index}-correct`"
                                v-model="item.correct_ja as string | null"
                            />
                        </FormField>
                        <FormField
                            :id="`m-${index}-why`"
                            label="Vì sao sai"
                            :error="err(`mistakes.${index}.explanation_vi`)"
                            class="md:col-span-2"
                            required
                        >
                            <textarea
                                :id="`m-${index}-why`"
                                v-model="item.explanation_vi as string | null"
                                rows="2"
                                class="field-control"
                            />
                        </FormField>
                    </div>
                </template>
            </RepeatableList>
        </section>

        <section
            aria-labelledby="g-diagrams"
            class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm"
        >
            <RepeatableList
                v-model="form.diagrams"
                title="Sơ đồ trực quan"
                description="Mỗi sơ đồ được kiểm tra trước khi lưu. Sơ đồ sai sẽ không được hiển thị cho người học."
                add-label="Thêm sơ đồ"
                :new-item="
                    () => ({
                        type: firstType('diagram_types'),
                        title_vi: null,
                        caption_vi: null,
                        definition: {},
                    })
                "
                :max="10"
            >
                <template #default="{ index }">
                    <DiagramEditor
                        v-model="form.diagrams[index]!"
                        :id-prefix="`diagrams-${index}`"
                        :types="options.diagram_types ?? []"
                        :errors="errors"
                        :enum-labels="enumLabels"
                    />
                </template>
            </RepeatableList>
        </section>

        <section class="grid gap-8 rounded-2xl border bg-card p-5 shadow-sm">
            <RepeatableList
                v-model="form.relations"
                title="Ngữ pháp liên quan"
                add-label="Thêm liên kết"
                :new-item="
                    () =>
                        blankRow(['related_grammar_point_id', 'type'], {
                            type: firstType('relation_types'),
                        })
                "
                :error="groupError('relations')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-3">
                        <FormField
                            :id="`r-${index}-target`"
                            label="Mẫu ngữ pháp"
                            class="md:col-span-2"
                            :error="
                                err(
                                    `relations.${index}.related_grammar_point_id`,
                                )
                            "
                            required
                        >
                            <select
                                :id="`r-${index}-target`"
                                v-model="item.related_grammar_point_id"
                                class="field-control font-ja"
                            >
                                <option :value="null" disabled>Chọn mẫu</option>
                                <option
                                    v-for="o in options.related_candidates"
                                    :key="o.value"
                                    :value="o.value"
                                >
                                    {{ o.label }}
                                </option>
                            </select>
                        </FormField>
                        <FormField
                            :id="`r-${index}-type`"
                            label="Quan hệ"
                            required
                        >
                            <select
                                :id="`r-${index}-type`"
                                v-model="item.type"
                                class="field-control"
                            >
                                <option
                                    v-for="o in options.relation_types"
                                    :key="o.value"
                                    :value="o.value"
                                >
                                    {{ o.label }}
                                </option>
                            </select>
                        </FormField>
                    </div>
                </template>
            </RepeatableList>

            <RepeatableList
                v-model="form.references"
                title="Tài liệu tham khảo"
                description="Chỉ ghi nguồn đã tham khảo. Không chép nguyên văn nội dung giáo trình."
                add-label="Thêm nguồn"
                :new-item="() => blankRow(['source_title', 'locator', 'note'])"
                :error="groupError('references')"
                :max="10"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-3">
                        <FormField
                            :id="`ref-${index}-title`"
                            label="Tên nguồn"
                            :error="err(`references.${index}.source_title`)"
                            required
                        >
                            <input
                                :id="`ref-${index}-title`"
                                v-model="item.source_title"
                                class="field-control"
                            />
                        </FormField>
                        <FormField
                            :id="`ref-${index}-locator`"
                            label="Vị trí (bài, trang)"
                        >
                            <input
                                :id="`ref-${index}-locator`"
                                v-model="item.locator"
                                class="field-control"
                            />
                        </FormField>
                        <FormField :id="`ref-${index}-note`" label="Ghi chú">
                            <input
                                :id="`ref-${index}-note`"
                                v-model="item.note"
                                class="field-control"
                            />
                        </FormField>
                    </div>
                </template>
            </RepeatableList>
        </section>

        <section
            aria-labelledby="g-seo"
            class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm"
        >
            <h2 id="g-seo" class="text-lg font-bold">SEO và thứ tự</h2>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField
                    id="g-seo-title"
                    label="Tiêu đề SEO"
                    hint="Để trống để dùng tiêu đề tự động."
                    :error="err('seo_title')"
                >
                    <input
                        id="g-seo-title"
                        v-model="form.seo_title"
                        class="field-control"
                        maxlength="255"
                    />
                </FormField>
                <FormField
                    id="g-seo-desc"
                    label="Mô tả SEO"
                    :error="err('seo_description')"
                >
                    <input
                        id="g-seo-desc"
                        v-model="form.seo_description"
                        class="field-control"
                        maxlength="320"
                    />
                </FormField>
                <FormField
                    id="g-sort"
                    label="Thứ tự trong bài"
                    :error="err('sort_order')"
                >
                    <input
                        id="g-sort"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        class="field-control"
                    />
                </FormField>
            </div>
        </section>
    </div>
</template>
