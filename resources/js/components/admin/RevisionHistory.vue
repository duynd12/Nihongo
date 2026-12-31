<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDateTime } from '@/lib/datetime';
import contentRoutes from '@/routes/admin/content';
import revisionRoutes from '@/routes/admin/revisions';
import type { ContentTypeKey, HistoryEntry } from '@/types/admin';

const props = defineProps<{
    entries: HistoryEntry[];
    type: ContentTypeKey;
    contentId: number;
}>();

function restore(entry: HistoryEntry): void {
    if (
        window.confirm(
            `Tạo bản nháp mới từ phiên bản ${entry.version}? Bản đó vẫn phải được duyệt lại.`,
        )
    ) {
        router.post(
            revisionRoutes.restore(entry.id).url,
            {},
            { preserveScroll: true },
        );
    }
}

const previewUrl = (entry: HistoryEntry) =>
    contentRoutes.preview(
        { type: props.type, id: props.contentId },
        { query: { revision: entry.id } },
    ).url;
</script>

<template>
    <section
        class="rounded-2xl border bg-card p-5 shadow-sm"
        aria-labelledby="history-title"
    >
        <h2 id="history-title" class="text-base font-bold">
            Lịch sử chỉnh sửa
        </h2>
        <p
            v-if="entries.length === 0"
            class="mt-2 text-sm text-muted-foreground"
        >
            Chưa có phiên bản nào được lưu qua CMS.
        </p>
        <ol v-else class="mt-3 grid gap-3">
            <li
                v-for="entry in entries"
                :key="entry.id"
                class="rounded-xl border p-3 text-sm"
            >
                <p class="flex items-center justify-between gap-2">
                    <b>Phiên bản {{ entry.version }}</b>
                    <StatusBadge
                        :status="entry.status"
                        :label="entry.status_label"
                    />
                </p>
                <p v-if="entry.change_summary" class="mt-1">
                    {{ entry.change_summary }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ entry.author ?? '—' }} ·
                    {{ formatDateTime(entry.updated_at) }}
                    <template v-if="entry.reviewer">
                        · duyệt bởi
                        <b class="text-foreground">{{ entry.reviewer }}</b>
                    </template>
                </p>
                <p v-if="entry.review_note" class="mt-1 text-xs italic">
                    “{{ entry.review_note }}”
                </p>
                <div class="mt-2 flex gap-3 text-xs font-semibold">
                    <Link
                        :href="previewUrl(entry)"
                        class="text-primary hover:underline"
                        >Xem</Link
                    >
                    <button
                        v-if="entry.can_restore"
                        type="button"
                        class="text-primary hover:underline"
                        @click="restore(entry)"
                    >
                        Khôi phục
                    </button>
                </div>
            </li>
        </ol>
    </section>
</template>
