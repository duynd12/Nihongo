<script setup lang="ts">
import { computed } from 'vue';
import FormField from '@/components/admin/FormField.vue';
import JaInput from '@/components/admin/JaInput.vue';
import LinesInput from '@/components/admin/LinesInput.vue';
import RepeatableList from '@/components/admin/RepeatableList.vue';
import type {
    EditorOptions,
    FieldErrors,
} from '@/components/admin/editors/types';

type Row = Record<string, unknown>;

export type ExerciseForm = {
    level_id: number | null;
    lesson_id: number | null;
    grammar_point_id: number | null;
    slug: string | null;
    title_vi: string | null;
    description_vi: string | null;
    kind: string;
    is_public_for_guests: boolean;
    sort_order: number | null;
    seo_title: string | null;
    seo_description: string | null;
    questions: Row[];
};

const props = defineProps<{ options: EditorOptions; errors: FieldErrors }>();
const form = defineModel<ExerciseForm>({ required: true });

const err = (key: string) => props.errors[key];
const questionErrors = (index: number) =>
    Object.entries(props.errors)
        .filter(
            ([key]) =>
                key === `questions.${index}` ||
                key.startsWith(`questions.${index}.`),
        )
        .map(([, message]) => message);

const lessons = computed(() =>
    (props.options.lessons ?? []).filter(
        (l) => l.level_id === form.value.level_id,
    ),
);
const modeOf = (type: unknown) =>
    (props.options.question_types ?? []).find((t) => t.value === type)?.mode as
        | 'choice'
        | 'text'
        | 'order'
        | undefined;

const newQuestion = (): Row => ({
    uid: null,
    type: 'multiple_choice',
    prompt_vi: '',
    content_ja: null,
    difficulty: 1,
    grammar_point_id: form.value.grammar_point_id,
    explanation_vi: '',
    accepted: [],
    tokens: [],
    also_accept: [],
    options: [newOption(true), newOption(false)],
});

function newOption(correct = false): Row {
    return {
        uid: null,
        label_ja: null,
        label_vi: null,
        is_correct: correct,
        why_vi: null,
    };
}

/** Exactly one correct option: ticking one unticks the others. */
function markCorrect(question: Row, index: number): void {
    question.options = (question.options as Row[]).map((o, i) => ({
        ...o,
        is_correct: i === index,
    }));
}

const hints: Record<string, string> = {
    multiple_choice: 'Một câu hỏi, nhiều phương án, một đáp án đúng.',
    particle_select:
        'Ghi câu có chỗ trống （　） ở "Câu tiếng Nhật"; mỗi phương án là một trợ từ.',
    error_identification:
        'Mỗi phương án là một phần của câu, theo đúng thứ tự; đánh dấu phần SAI là "đáp án".',
    grammar_comparison:
        'Ghi câu có chỗ trống; mỗi phương án là một mẫu ngữ pháp.',
    fill_blank:
        'Ghi câu có chỗ trống ở "Câu tiếng Nhật"; liệt kê mọi cách điền được chấp nhận.',
    conjugation:
        'Ghi từ gốc ở "Câu tiếng Nhật" (ví dụ {食|た}べます) và yêu cầu ở "Đề bài".',
    translation:
        'Việt → Nhật: để trống "Câu tiếng Nhật". Nhật → Việt: ghi câu cần dịch. Liệt kê mọi bản dịch được chấp nhận.',
    sentence_order:
        'Mỗi dòng một mảnh, theo ĐÚNG thứ tự. Người học sẽ thấy các mảnh bị xáo trộn.',
};
</script>

<template>
    <div class="grid gap-6">
        <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
            <h2 class="text-lg font-bold">Thông tin bài tập</h2>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField
                    id="x-level"
                    label="Cấp độ"
                    :error="err('level_id')"
                    required
                >
                    <select
                        id="x-level"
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
                    id="x-lesson"
                    label="Bài học"
                    :error="err('lesson_id')"
                >
                    <select
                        id="x-lesson"
                        v-model="form.lesson_id"
                        class="field-control"
                    >
                        <option :value="null">Không gắn với bài nào</option>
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
                    id="x-grammar"
                    label="Mẫu ngữ pháp chính"
                    :error="err('grammar_point_id')"
                >
                    <select
                        id="x-grammar"
                        v-model="form.grammar_point_id"
                        class="field-control"
                    >
                        <option :value="null">Không gắn</option>
                        <option
                            v-for="g in options.grammar"
                            :key="g.value"
                            :value="g.value"
                        >
                            {{ g.label }}
                        </option>
                    </select>
                </FormField>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <FormField
                    id="x-title"
                    label="Tiêu đề"
                    :error="err('title_vi')"
                    required
                >
                    <input
                        id="x-title"
                        v-model="form.title_vi"
                        class="field-control"
                        maxlength="255"
                    />
                </FormField>
                <FormField
                    id="x-slug"
                    label="Đường dẫn (slug)"
                    hint="Ví dụ: n5-bai-1-tro-tu-wa"
                    :error="err('slug')"
                    required
                >
                    <input
                        id="x-slug"
                        v-model="form.slug"
                        class="field-control font-mono"
                    />
                </FormField>
            </div>
            <FormField
                id="x-desc"
                label="Mô tả ngắn"
                :error="err('description_vi')"
            >
                <input
                    id="x-desc"
                    v-model="form.description_vi"
                    class="field-control"
                    maxlength="500"
                />
            </FormField>
            <div class="grid gap-4 md:grid-cols-3">
                <FormField
                    id="x-kind"
                    label="Hình thức"
                    :error="err('kind')"
                    required
                >
                    <select
                        id="x-kind"
                        v-model="form.kind"
                        class="field-control"
                    >
                        <option
                            v-for="k in options.kinds"
                            :key="k.value"
                            :value="k.value"
                        >
                            {{ k.label }}
                        </option>
                    </select>
                </FormField>
                <FormField
                    id="x-sort"
                    label="Thứ tự"
                    :error="err('sort_order')"
                >
                    <input
                        id="x-sort"
                        v-model.number="form.sort_order"
                        type="number"
                        min="0"
                        class="field-control"
                    />
                </FormField>
                <label
                    class="flex items-center gap-2 self-end pb-2 text-sm font-semibold"
                >
                    <input
                        v-model="form.is_public_for_guests"
                        type="checkbox"
                        class="size-4 accent-primary"
                    />
                    Cho khách làm thử (không cần đăng nhập)
                </label>
            </div>
        </section>

        <section class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm">
            <RepeatableList
                v-model="form.questions"
                title="Câu hỏi"
                add-label="Thêm câu hỏi"
                description="Đáp án và giải thích chỉ được gửi cho người học SAU khi họ trả lời."
                :new-item="newQuestion"
                :error="err('questions')"
                :max="50"
            >
                <template #default="{ item, index }">
                    <div class="grid gap-3">
                        <div class="grid gap-3 md:grid-cols-[1fr_8rem]">
                            <FormField
                                :id="`q-${index}-type`"
                                label="Dạng câu hỏi"
                                required
                            >
                                <select
                                    :id="`q-${index}-type`"
                                    v-model="item.type"
                                    class="field-control"
                                >
                                    <option
                                        v-for="t in options.question_types"
                                        :key="t.value"
                                        :value="t.value"
                                    >
                                        {{ t.label }}
                                    </option>
                                </select>
                            </FormField>
                            <FormField
                                :id="`q-${index}-diff`"
                                label="Độ khó (1–5)"
                                required
                            >
                                <input
                                    :id="`q-${index}-diff`"
                                    v-model.number="item.difficulty"
                                    type="number"
                                    min="1"
                                    max="5"
                                    class="field-control"
                                />
                            </FormField>
                        </div>
                        <p
                            class="-mt-1 rounded-lg bg-secondary/50 px-3 py-2 text-xs"
                        >
                            <b>Cách soạn:</b> {{ hints[item.type as string] }}
                        </p>
                        <FormField
                            :id="`q-${index}-prompt`"
                            label="Đề bài (tiếng Việt)"
                            :error="err(`questions.${index}.prompt_vi`)"
                            required
                        >
                            <input
                                :id="`q-${index}-prompt`"
                                v-model="item.prompt_vi"
                                class="field-control"
                            />
                        </FormField>
                        <FormField
                            :id="`q-${index}-ja`"
                            label="Câu tiếng Nhật"
                            :error="err(`questions.${index}.content_ja`)"
                        >
                            <JaInput
                                :id="`q-${index}-ja`"
                                v-model="item.content_ja as string | null"
                                :maxlength="1000"
                            />
                        </FormField>

                        <div
                            v-if="modeOf(item.type) === 'choice'"
                            class="grid gap-2"
                        >
                            <p class="text-sm font-bold">
                                Phương án
                                <span class="font-normal text-muted-foreground"
                                    >(chọn đáp án đúng ở ô tròn)</span
                                >
                            </p>
                            <div
                                v-for="(option, o) in item.options as Record<
                                    string,
                                    unknown
                                >[]"
                                :key="o"
                                class="grid gap-2 rounded-lg border p-3 md:grid-cols-[auto_1fr_1fr_auto]"
                                :class="
                                    option.is_correct
                                        ? 'border-success bg-success/5'
                                        : ''
                                "
                            >
                                <label
                                    class="flex items-center gap-1 text-xs font-semibold"
                                >
                                    <input
                                        type="radio"
                                        :name="`q-${index}-correct`"
                                        :checked="Boolean(option.is_correct)"
                                        class="size-4 accent-success"
                                        @change="markCorrect(item, o)"
                                    />
                                    Đúng
                                </label>
                                <JaInput
                                    :id="`q-${index}-o-${o}-ja`"
                                    v-model="option.label_ja as string | null"
                                    :maxlength="500"
                                    placeholder="Tiếng Nhật"
                                />
                                <input
                                    v-model="option.label_vi"
                                    class="field-control"
                                    placeholder="Tiếng Việt (nếu cần)"
                                    :aria-label="`Phương án ${o + 1} tiếng Việt`"
                                />
                                <button
                                    type="button"
                                    class="rounded p-1 text-xs font-semibold text-destructive hover:bg-destructive/10 disabled:opacity-30"
                                    :disabled="
                                        (item.options as unknown[]).length <= 2
                                    "
                                    @click="
                                        item.options = (
                                            item.options as unknown[]
                                        ).filter((_, i) => i !== o)
                                    "
                                >
                                    Xoá
                                </button>
                                <input
                                    v-if="!option.is_correct"
                                    v-model="option.why_vi"
                                    class="field-control md:col-span-4"
                                    placeholder="Vì sao phương án này sai? (bắt buộc khi xuất bản)"
                                    :aria-label="`Vì sao phương án ${o + 1} sai`"
                                />
                            </div>
                            <button
                                v-if="(item.options as unknown[]).length < 8"
                                type="button"
                                class="justify-self-start rounded-lg border px-3 py-1.5 text-sm font-semibold hover:border-primary hover:text-primary"
                                @click="
                                    item.options = [
                                        ...(item.options as Row[]),
                                        newOption(),
                                    ]
                                "
                            >
                                + Thêm phương án
                            </button>
                        </div>

                        <FormField
                            v-else-if="modeOf(item.type) === 'text'"
                            :id="`q-${index}-accepted`"
                            label="Đáp án được chấp nhận (mỗi dòng một đáp án)"
                            hint="Có thể dùng furigana: {食|た}べて chấp nhận cả 食べて và たべて. Hệ thống bỏ qua dấu câu, khoảng trắng, chữ hoa/thường."
                            required
                        >
                            <LinesInput
                                :id="`q-${index}-accepted`"
                                v-model="item.accepted as string[]"
                                :rows="3"
                                japanese
                            />
                        </FormField>

                        <div v-else class="grid gap-3 md:grid-cols-2">
                            <FormField
                                :id="`q-${index}-tokens`"
                                label="Các mảnh, theo đúng thứ tự (mỗi dòng một mảnh)"
                                required
                            >
                                <LinesInput
                                    :id="`q-${index}-tokens`"
                                    v-model="item.tokens as string[]"
                                    :rows="5"
                                    japanese
                                />
                            </FormField>
                            <FormField
                                :id="`q-${index}-also`"
                                label="Câu khác cũng đúng (mỗi dòng một câu)"
                                hint="Khi tiếng Nhật cho phép đổi trật tự, ví dụ đưa 毎日 lên đầu."
                            >
                                <LinesInput
                                    :id="`q-${index}-also`"
                                    v-model="item.also_accept as string[]"
                                    :rows="5"
                                    japanese
                                />
                            </FormField>
                        </div>

                        <FormField
                            :id="`q-${index}-explain`"
                            label="Giải thích (hiện sau khi trả lời)"
                            :error="err(`questions.${index}.explanation_vi`)"
                            required
                        >
                            <textarea
                                :id="`q-${index}-explain`"
                                v-model="item.explanation_vi as string"
                                rows="2"
                                class="field-control"
                            />
                        </FormField>
                        <FormField
                            :id="`q-${index}-grammar`"
                            label="Ngữ pháp liên quan"
                            hint="Người học trả lời sai sẽ thấy liên kết ôn lại mẫu này."
                        >
                            <select
                                :id="`q-${index}-grammar`"
                                v-model="item.grammar_point_id"
                                class="field-control"
                            >
                                <option :value="null">Không gắn</option>
                                <option
                                    v-for="g in options.grammar"
                                    :key="g.value"
                                    :value="g.value"
                                >
                                    {{ g.label }}
                                </option>
                            </select>
                        </FormField>
                        <ul
                            v-if="questionErrors(index).length > 0"
                            class="list-disc rounded-lg bg-destructive/5 py-2 pr-3 pl-8 text-sm font-semibold text-destructive"
                        >
                            <li
                                v-for="message in questionErrors(index)"
                                :key="message"
                            >
                                {{ message }}
                            </li>
                        </ul>
                    </div>
                </template>
            </RepeatableList>
        </section>
    </div>
</template>
