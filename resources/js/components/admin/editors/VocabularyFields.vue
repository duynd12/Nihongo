<script setup lang="ts">
import { computed } from 'vue';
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

export type VocabularyForm = {
    level_id: number | null;
    lesson_id: number | null;
    slug: string | null;
    kanji: string | null;
    hiragana: string | null;
    katakana: string | null;
    romaji: string | null;
    meaning_vi: string | null;
    word_type: string | null;
    verb_group: string | null;
    pitch_accent: string | null;
    note_vi: string | null;
    audio_asset_id: number | null;
    image_asset_id: number | null;
    sort_order: number | null;
    examples: Row[];
    relations: Row[];
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<VocabularyForm>({ required: true });

const lessons = computed(() =>
    (props.options.lessons ?? []).filter(
        (l) => l.level_id === form.value.level_id,
    ),
);
const err = (key: string) => props.errors[key];
const groupError = (prefix: string) =>
    Object.entries(props.errors).find(([key]) =>
        key.startsWith(`${prefix}.`),
    )?.[1];
</script>

<template>
    <div class="grid gap-8">
        <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Từ vựng</h2>
            <p class="-mt-2 text-sm text-muted-foreground">
                Kanji, ảnh và âm thanh là <b>không bắt buộc</b>. Cần ít nhất
                hiragana hoặc katakana.
            </p>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField id="v-kanji" label="Kanji" :error="err('kanji')">
                    <input
                        id="v-kanji"
                        v-model="form.kanji"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField
                    id="v-hira"
                    label="Hiragana"
                    :error="err('hiragana')"
                >
                    <input
                        id="v-hira"
                        v-model="form.hiragana"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField
                    id="v-kata"
                    label="Katakana"
                    :error="err('katakana')"
                >
                    <input
                        id="v-kata"
                        v-model="form.katakana"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField
                    id="v-romaji"
                    label="Romaji"
                    :error="err('romaji')"
                    required
                >
                    <input
                        id="v-romaji"
                        v-model="form.romaji"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="v-meaning"
                    label="Nghĩa tiếng Việt"
                    :error="err('meaning_vi')"
                    class="md:col-span-2"
                    required
                >
                    <input
                        id="v-meaning"
                        v-model="form.meaning_vi"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="v-type"
                    label="Loại từ"
                    :error="err('word_type')"
                    required
                >
                    <select
                        id="v-type"
                        v-model="form.word_type"
                        class="field-control"
                    >
                        <option :value="null" disabled>Chọn loại từ</option>
                        <option
                            v-for="o in options.word_types"
                            :key="o.value"
                            :value="o.value"
                        >
                            {{ o.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="v-group"
                    label="Nhóm động từ"
                    :error="err('verb_group')"
                >
                    <select
                        id="v-group"
                        v-model="form.verb_group"
                        class="field-control"
                    >
                        <option :value="null">Không áp dụng</option>
                        <option
                            v-for="o in options.verb_groups"
                            :key="o.value"
                            :value="o.value"
                        >
                            {{ o.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="v-slug"
                    label="Đường dẫn (slug)"
                    :error="err('slug')"
                    required
                >
                    <input
                        id="v-slug"
                        v-model="form.slug"
                        class="field-control font-mono"
                    />
                </FormField>
                <FormField
                    id="v-level"
                    label="Cấp độ"
                    :error="err('level_id')"
                    required
                >
                    <select
                        id="v-level"
                        v-model="form.level_id"
                        class="field-control"
                        @change="form.lesson_id = null"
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
                    id="v-lesson"
                    label="Bài học"
                    :error="err('lesson_id')"
                >
                    <select
                        id="v-lesson"
                        v-model="form.lesson_id"
                        class="field-control"
                    >
                        <option :value="null">Không thuộc bài nào</option>
                        <option
                            v-for="l in lessons"
                            :key="l.value"
                            :value="l.value"
                        >
                            {{ l.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="v-sort"
                    label="Thứ tự"
                    :error="err('sort_order')"
                >
                    <input
                        id="v-sort"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        class="field-control"
                    />
                </FormField>
            </div>
            <FormField id="v-note" label="Ghi chú" :error="err('note_vi')">
                <textarea
                    id="v-note"
                    v-model="form.note_vi"
                    rows="2"
                    class="field-control"
                />
            </FormField>
            <div class="grid gap-4 md:grid-cols-2">
                <MediaPicker
                    v-model="form.audio_asset_id"
                    kind="audio"
                    id-prefix="v-audio"
                    label="Âm thanh cách đọc"
                />
                <MediaPicker
                    v-model="form.image_asset_id"
                    kind="image"
                    id-prefix="v-image"
                    label="Ảnh minh hoạ"
                />
            </div>
            <p
                v-if="err('audio_asset_id') || err('image_asset_id')"
                class="text-sm font-semibold text-destructive"
            >
                {{ err('audio_asset_id') ?? err('image_asset_id') }}
            </p>
        </section>

        <section class="grid gap-8 rounded-2xl border bg-card p-5 shadow-sm">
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
                            'audio_asset_id',
                        ])
                "
                :error="groupError('examples')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3">
                        <FormField
                            :id="`ve-${index}-ja`"
                            label="Câu tiếng Nhật"
                            :error="err(`examples.${index}.sentence_ja`)"
                            required
                        >
                            <JaInput
                                :id="`ve-${index}-ja`"
                                v-model="item.sentence_ja as string | null"
                                multiline
                            />
                        </FormField>
                        <div class="grid gap-3 md:grid-cols-2">
                            <FormField
                                :id="`ve-${index}-vi`"
                                label="Dịch tiếng Việt"
                                :error="err(`examples.${index}.translation_vi`)"
                                required
                            >
                                <input
                                    :id="`ve-${index}-vi`"
                                    v-model="item.translation_vi"
                                    class="field-control"
                                />
                            </FormField>
                            <FormField
                                :id="`ve-${index}-romaji`"
                                label="Romaji"
                            >
                                <input
                                    :id="`ve-${index}-romaji`"
                                    v-model="item.romaji"
                                    class="field-control"
                                />
                            </FormField>
                        </div>
                        <MediaPicker
                            v-model="item.audio_asset_id as number | null"
                            kind="audio"
                            :id-prefix="`ve-${index}-audio`"
                            label="Âm thanh câu ví dụ"
                        />
                    </div>
                </template>
            </RepeatableList>

            <RepeatableList
                v-model="form.relations"
                title="Từ liên quan"
                add-label="Thêm từ liên quan"
                :new-item="
                    () =>
                        blankRow(['related_vocabulary_id', 'type'], {
                            type: String(
                                options.relation_types?.[0]?.value ?? '',
                            ),
                        })
                "
                :error="groupError('relations')"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-3">
                        <FormField
                            :id="`vr-${index}-word`"
                            label="Từ"
                            class="md:col-span-2"
                            :error="
                                err(`relations.${index}.related_vocabulary_id`)
                            "
                            required
                        >
                            <select
                                :id="`vr-${index}-word`"
                                v-model="item.related_vocabulary_id"
                                class="field-control font-ja"
                            >
                                <option :value="null" disabled>Chọn từ</option>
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
                            :id="`vr-${index}-type`"
                            label="Quan hệ"
                            required
                        >
                            <select
                                :id="`vr-${index}-type`"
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
        </section>
    </div>
</template>
