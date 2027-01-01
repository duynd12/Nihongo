<script setup lang="ts">
import { computed } from 'vue';
import type { SnapshotChange } from '@/types/admin';

/**
 * What the open revision changes compared to the published page,
 * so the reviewer sees exactly what they are approving.
 */
const props = defineProps<{ changes: SnapshotChange[] }>();

const FIELD_LABELS: Record<string, string> = {
    title_vi: 'Tiêu đề',
    title_ja: 'Tiêu đề tiếng Nhật',
    summary_vi: 'Tóm tắt',
    body_md: 'Giải thích',
    structure_ja: 'Cấu trúc',
    meaning_vi: 'Nghĩa',
    slug: 'Đường dẫn',
    level_id: 'Cấp độ',
    lesson_id: 'Bài học',
    definition: 'Sơ đồ',
    examples: 'Ví dụ',
    sections: 'Mục giải thích',
    mistakes: 'Lỗi hay gặp',
    diagrams: 'Sơ đồ',
    components: 'Thành phần',
    conjugations: 'Cách chia',
    grammar_point_ids: 'Các mẫu so sánh',
    kanji: 'Kanji',
    character: 'Chữ kanji',
    han_viet: 'Âm Hán Việt',
    on_readings: 'Âm on',
    kun_readings: 'Âm kun',
    stroke_count: 'Số nét',
    topic: 'Chủ đề',
    mnemonic_vi: 'Mẹo nhớ',
    words: 'Từ ví dụ',
    hiragana: 'Hiragana',
    katakana: 'Katakana',
    romaji: 'Romaji',
    word_type: 'Từ loại',
    seo_title: 'Tiêu đề SEO',
    seo_description: 'Mô tả SEO',
    sort_order: 'Thứ tự',
};

function label(path: string): string {
    return path
        .split('.')
        .map((part) =>
            /^\d+$/.test(part)
                ? `#${Number(part) + 1}`
                : (FIELD_LABELS[part] ?? part),
        )
        .join(' › ');
}

function show(value: unknown): string {
    if (value === null || value === undefined || value === '') {
        return '(trống)';
    }

    return typeof value === 'string' ? value : JSON.stringify(value);
}

const rows = computed(() =>
    props.changes.map((c) => ({
        ...c,
        label: label(c.path),
        before: show(c.before),
        after: show(c.after),
    })),
);
</script>

<template>
    <details class="rounded-xl border bg-card text-sm" open>
        <summary class="cursor-pointer px-3 py-2 font-bold">
            Thay đổi so với bản đang xuất bản
            <span class="text-primary">({{ changes.length }})</span>
        </summary>
        <p v-if="changes.length === 0" class="px-3 pb-3 text-muted-foreground">
            Chưa có thay đổi nào.
        </p>
        <ul v-else class="grid gap-2 px-3 pb-3">
            <li
                v-for="row in rows"
                :key="row.path"
                class="grid gap-1 border-t pt-2"
            >
                <b class="text-xs">{{ row.label }}</b>
                <del
                    class="rounded bg-destructive/10 px-2 py-1 text-xs break-words text-destructive"
                    >{{ row.before }}</del
                >
                <ins
                    class="rounded bg-success/10 px-2 py-1 text-xs break-words text-success no-underline"
                    >{{ row.after }}</ins
                >
            </li>
        </ul>
    </details>
</template>
