<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from '@/components/admin/Pagination.vue';
import { formatDateTime } from '@/lib/datetime';
import { index as auditIndex } from '@/routes/admin/audit-logs';
import type { PageMeta } from '@/types/admin';

type Log = {
    id: number;
    action: string;
    actor: string | null;
    subject_type: string | null;
    subject_id: number | null;
    subject_label: string | null;
    changes: Record<string, unknown> | null;
    ip_address: string | null;
    created_at: string;
};

const props = defineProps<{
    logs: Log[];
    meta: PageMeta;
    actions: string[];
    filters: { action: string };
}>();

const action = ref(props.filters.action);

/** Vietnamese names for audit actions; unknown ones show their code. */
const actionLabels: Record<string, string> = {
    'content.created': 'Tạo nội dung',
    'content.draft_saved': 'Lưu bản nháp',
    'content.unpublished': 'Gỡ xuất bản',
    'content.archived': 'Lưu trữ',
    'revision.submitted': 'Gửi duyệt',
    'revision.published': 'Duyệt và xuất bản',
    'revision.rejected': 'Trả lại',
    'revision.restored': 'Khôi phục phiên bản',
    'user.role_changed': 'Đổi vai trò',
    'media.uploaded': 'Tải media lên',
};

function filter(): void {
    router.get(
        auditIndex().url,
        { action: action.value || undefined },
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <Head title="Nhật ký thao tác – CMS" />

    <div class="mx-auto grid w-full max-w-6xl gap-6 p-4 md:p-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-primary">Quản trị</p>
                <h1 class="text-2xl font-bold">Nhật ký thao tác</h1>
                <p class="text-sm text-muted-foreground">
                    Chỉ ghi thêm, không bao giờ sửa hay xoá.
                </p>
            </div>
            <div>
                <label for="action" class="sr-only">Lọc theo thao tác</label>
                <select
                    id="action"
                    v-model="action"
                    class="field-control"
                    @change="filter"
                >
                    <option value="">Mọi thao tác</option>
                    <option v-for="a in actions" :key="a" :value="a">
                        {{ actionLabels[a] ?? a }}
                    </option>
                </select>
            </div>
        </header>

        <div class="overflow-x-auto rounded-2xl border bg-card shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-secondary/60 text-left">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Thời gian
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Người thực hiện
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Thao tác
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Đối tượng
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Chi tiết
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-if="logs.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            Chưa có thao tác nào.
                        </td>
                    </tr>
                    <tr v-for="log in logs" :key="log.id" class="align-top">
                        <td
                            class="px-4 py-3 whitespace-nowrap text-muted-foreground"
                        >
                            {{ formatDateTime(log.created_at) }}
                        </td>
                        <td class="px-4 py-3 font-semibold">
                            {{ log.actor ?? 'Hệ thống' }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                class="rounded-md bg-secondary px-2 py-0.5 text-xs font-bold text-secondary-foreground"
                                >{{
                                    actionLabels[log.action] ?? log.action
                                }}</span
                            >
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-ja font-semibold">{{
                                log.subject_label ?? '—'
                            }}</span>
                            <span
                                v-if="log.subject_type"
                                class="block text-xs text-muted-foreground"
                                >{{ log.subject_type }} #{{
                                    log.subject_id
                                }}</span
                            >
                        </td>
                        <td class="px-4 py-3 text-xs text-muted-foreground">
                            <code v-if="log.changes" class="break-all">{{
                                JSON.stringify(log.changes)
                            }}</code>
                            <span v-if="log.ip_address" class="block"
                                >IP {{ log.ip_address }}</span
                            >
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :meta="meta" />
    </div>
</template>
