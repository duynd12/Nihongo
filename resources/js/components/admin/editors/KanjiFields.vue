<script setup lang="ts">
import FormField from '@/components/admin/FormField.vue';
import JaInput from '@/components/admin/JaInput.vue';
import RepeatableList from '@/components/admin/RepeatableList.vue';
import { blankRow } from '@/components/admin/editors/types';
import type {
    EditorOptions,
    FieldErrors,
} from '@/components/admin/editors/types';

export type KanjiForm = {
    level_id: number | null;
    slug: string | null;
    character: string | null;
    han_viet: string | null;
    meaning_vi: string | null;
    on_readings: string | null;
    kun_readings: string | null;
    stroke_count: number | null;
    topic: string | null;
    mnemonic_vi: string | null;
    note_vi: string | null;
    sort_order: number | null;
    words: Record<string, unknown>[];
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<KanjiForm>({ required: true });

const err = (key: string) => props.errors[key];
const wordsError = () =>
    Object.entries(props.errors).find(([key]) => key.startsWith('words.'))?.[1];
</script>

<template>
    <div class="grid gap-8">
        <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Kanji</h2>
            <p class="-mt-2 text-sm text-muted-foreground">
                Nhiều cách đọc thì ngăn bằng <b>、</b>, phần hiragana đi kèm để
                trong <b>（）</b>. Ví dụ:
                <b lang="ja">い（く）、おこな（う）</b>
            </p>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField
                    id="k-char"
                    label="Chữ kanji"
                    :error="err('character')"
                    required
                >
                    <input
                        id="k-char"
                        v-model="form.character"
                        lang="ja"
                        class="field-control font-ja text-2xl"
                    />
                </FormField>
                <FormField
                    id="k-hanviet"
                    label="Âm Hán Việt"
                    :error="err('han_viet')"
                    required
                >
                    <input
                        id="k-hanviet"
                        v-model="form.han_viet"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="k-strokes"
                    label="Số nét"
                    :error="err('stroke_count')"
                    required
                >
                    <input
                        id="k-strokes"
                        v-model.number="form.stroke_count"
                        type="number"
                        min="1"
                        max="64"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="k-meaning"
                    label="Nghĩa tiếng Việt"
                    :error="err('meaning_vi')"
                    class="md:col-span-3"
                    required
                >
                    <input
                        id="k-meaning"
                        v-model="form.meaning_vi"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="k-on"
                    label="Âm on (katakana)"
                    :error="err('on_readings')"
                >
                    <input
                        id="k-on"
                        v-model="form.on_readings"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField
                    id="k-kun"
                    label="Âm kun (hiragana)"
                    :error="err('kun_readings')"
                    class="md:col-span-2"
                >
                    <input
                        id="k-kun"
                        v-model="form.kun_readings"
                        lang="ja"
                        class="field-control font-ja"
                    />
                </FormField>
                <FormField
                    id="k-topic"
                    label="Chủ đề"
                    :error="err('topic')"
                    required
                >
                    <select
                        id="k-topic"
                        v-model="form.topic"
                        class="field-control"
                    >
                        <option :value="null" disabled>Chọn chủ đề</option>
                        <option
                            v-for="o in options.topics"
                            :key="o.value"
                            :value="o.value"
                        >
                            {{ o.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="k-level"
                    label="Cấp độ"
                    :error="err('level_id')"
                    required
                >
                    <select
                        id="k-level"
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
                    id="k-sort"
                    label="Thứ tự"
                    :error="err('sort_order')"
                >
                    <input
                        id="k-sort"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        class="field-control"
                    />
                </FormField>
                <FormField
                    id="k-slug"
                    label="Đường dẫn (slug)"
                    :error="err('slug')"
                    class="md:col-span-3"
                    required
                >
                    <input
                        id="k-slug"
                        v-model="form.slug"
                        class="field-control font-mono"
                    />
                </FormField>
            </div>
            <FormField
                id="k-mnemonic"
                label="Mẹo nhớ (Markdown, in đậm bằng **chữ**)"
                :error="err('mnemonic_vi')"
            >
                <textarea
                    id="k-mnemonic"
                    v-model="form.mnemonic_vi"
                    rows="3"
                    class="field-control"
                />
            </FormField>
            <FormField id="k-note" label="Ghi chú" :error="err('note_vi')">
                <textarea
                    id="k-note"
                    v-model="form.note_vi"
                    rows="2"
                    class="field-control"
                />
            </FormField>
        </section>

        <section class="rounded-2xl border bg-card p-5 shadow-sm">
            <RepeatableList
                v-model="form.words"
                title="Từ ví dụ"
                add-label="Thêm từ"
                :new-item="() => blankRow(['word_ja', 'romaji', 'meaning_vi'])"
                :error="wordsError()"
                :max="20"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3 md:grid-cols-3">
                        <FormField
                            :id="`kw-${index}-ja`"
                            label="Từ tiếng Nhật"
                            :error="err(`words.${index}.word_ja`)"
                            required
                        >
                            <JaInput
                                :id="`kw-${index}-ja`"
                                v-model="item.word_ja as string | null"
                                :maxlength="200"
                            />
                        </FormField>
                        <FormField
                            :id="`kw-${index}-romaji`"
                            label="Romaji"
                            :error="err(`words.${index}.romaji`)"
                        >
                            <input
                                :id="`kw-${index}-romaji`"
                                v-model="item.romaji"
                                class="field-control"
                            />
                        </FormField>
                        <FormField
                            :id="`kw-${index}-vi`"
                            label="Nghĩa tiếng Việt"
                            :error="err(`words.${index}.meaning_vi`)"
                            required
                        >
                            <input
                                :id="`kw-${index}-vi`"
                                v-model="item.meaning_vi"
                                class="field-control"
                            />
                        </FormField>
                    </div>
                </template>
            </RepeatableList>
        </section>
    </div>
</template>
