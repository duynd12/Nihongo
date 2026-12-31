<script setup lang="ts">
import RevisionChanges from '@/components/admin/RevisionChanges.vue';
import { Link, router } from '@inertiajs/vue3';
import { Archive, CheckCircle2, Eye, EyeOff, Send, Undo2 } from '@lucide/vue';
import { ref } from 'vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDateTime } from '@/lib/datetime';
import contentRoutes from '@/routes/admin/content';
import revisionRoutes from '@/routes/admin/revisions';
import type { EditorProps } from '@/types/admin';

/**
 * Where an item is in the editorial workflow, and the next steps this user may take.
 * Buttons are hints; the server re-checks every action.
 */
const props = defineProps<{
    type: EditorProps['type'];
    content: NonNullable<EditorProps['content']>;
    revision: EditorProps['revision'];
    can: EditorProps['can'];
    dirty: boolean;
    workflowError?: string;
}>();

const rejecting = ref(false);
const note = ref('');
const noteError = ref<string | null>(null);
const busy = ref(false);

function post(
    url: string,
    data: Record<string, string> = {},
    confirmText?: string,
): void {
    if (confirmText && !window.confirm(confirmText)) {
        return;
    }

    busy.value = true;
    router.post(url, data, {
        preserveScroll: true,
        onFinish: () => (busy.value = false),
        onError: (errors) => (noteError.value = errors.note ?? null),
        onSuccess: () => {
            rejecting.value = false;
            note.value = '';
        },
    });
}

const target = { type: props.type.value, id: props.content.id };
</script>

<template>
    <aside
        class="grid gap-4 rounded-2xl border bg-card p-5 shadow-sm"
        aria-label="Quy trình duyệt"
    >
        <div class="grid gap-2 text-sm">
            <p class="flex items-center justify-between gap-2">
                <span class="text-muted-foreground">Trang công khai</span>
                <StatusBadge
                    :status="content.status"
                    :label="content.status_label"
                />
            </p>
            <p v-if="revision" class="flex items-center justify-between gap-2">
                <span class="text-muted-foreground"
                    >Bản đang sửa (v{{ revision.version }})</span
                >
                <StatusBadge
                    :status="revision.status"
                    :label="revision.status_label"
                />
            </p>
            <p v-else class="text-muted-foreground">
                Chưa có bản nháp. Lưu thay đổi để tạo bản nháp mới.
            </p>
            <p v-if="revision" class="text-xs text-muted-foreground">
                Viết bởi
                <b class="text-foreground">{{ revision.author ?? '—' }}</b>
                <template
                    v-if="
                        revision.editor && revision.editor !== revision.author
                    "
                >
                    · sửa bởi
                    <b class="text-foreground">{{ revision.editor }}</b>
                </template>
                · {{ formatDateTime(revision.updated_at) }}
            </p>
        </div>

        <div
            v-if="revision?.status === 'rejected' && revision.review_note"
            class="rounded-xl border-l-4 border-destructive bg-destructive/5 p-3 text-sm"
        >
            <p class="font-bold text-destructive">
                Người duyệt góp ý ({{ revision.reviewer }}):
            </p>
            <p class="mt-1 whitespace-pre-line">{{ revision.review_note }}</p>
        </div>

        <div
            v-if="revision && revision.publish_problems.length > 0"
            class="rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-3 text-sm"
        >
            <p class="font-bold">Chưa đủ để xuất bản:</p>
            <ul class="mt-1 list-disc pl-5">
                <li v-for="problem in revision.publish_problems" :key="problem">
                    {{ problem }}
                </li>
            </ul>
        </div>

        <RevisionChanges v-if="revision?.changes" :changes="revision.changes" />

        <p
            v-if="workflowError"
            role="alert"
            class="rounded-xl bg-destructive/10 p-3 text-sm font-medium whitespace-pre-line text-destructive"
        >
            {{ workflowError }}
        </p>

        <p v-if="dirty" class="text-xs font-semibold text-highlight">
            Có thay đổi chưa lưu. Hãy lưu bản nháp trước khi gửi duyệt hoặc xem
            trước.
        </p>

        <div class="grid gap-2">
            <Link
                v-if="can.preview"
                :href="contentRoutes.preview(target).url"
                class="inline-flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold hover:border-primary hover:text-primary"
            >
                <Eye class="size-4" aria-hidden="true" /> Xem trước như người
                học
            </Link>
            <a
                v-if="content.public_url"
                :href="content.public_url"
                target="_blank"
                rel="noopener"
                class="text-center text-xs text-primary underline-offset-4 hover:underline"
                >Mở trang đang xuất bản ↗</a
            >

            <button
                v-if="can.submit && revision"
                type="button"
                :disabled="busy || dirty"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
                @click="post(revisionRoutes.submit(revision.id).url)"
            >
                <Send class="size-4" aria-hidden="true" /> Gửi duyệt
            </button>

            <template v-if="can.publish && revision">
                <button
                    type="button"
                    :disabled="busy || dirty"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-success px-3 py-2 text-sm font-semibold text-white hover:bg-success/90 disabled:opacity-50"
                    @click="
                        post(
                            revisionRoutes.publish(revision.id).url,
                            {},
                            'Duyệt và xuất bản bản này? Người học sẽ thấy ngay.',
                        )
                    "
                >
                    <CheckCircle2 class="size-4" aria-hidden="true" /> Duyệt và
                    xuất bản
                </button>
                <button
                    v-if="!rejecting"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-destructive/40 px-3 py-2 text-sm font-semibold text-destructive hover:bg-destructive/5"
                    @click="rejecting = true"
                >
                    <Undo2 class="size-4" aria-hidden="true" /> Trả lại để sửa
                </button>
                <form
                    v-else
                    class="grid gap-2"
                    @submit.prevent="
                        post(revisionRoutes.reject(revision.id).url, { note })
                    "
                >
                    <label for="reject-note" class="text-sm font-semibold"
                        >Góp ý cho người viết</label
                    >
                    <textarea
                        id="reject-note"
                        v-model="note"
                        rows="3"
                        required
                        class="field-control"
                        :aria-invalid="noteError !== null"
                    />
                    <p v-if="noteError" class="text-sm text-destructive">
                        {{ noteError }}
                    </p>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            :disabled="busy"
                            class="flex-1 rounded-lg bg-destructive px-3 py-2 text-sm font-semibold text-white"
                        >
                            Trả lại
                        </button>
                        <button
                            type="button"
                            class="rounded-lg border px-3 py-2 text-sm"
                            @click="rejecting = false"
                        >
                            Huỷ
                        </button>
                    </div>
                </form>
            </template>
            <p
                v-else-if="revision?.status === 'pending_review'"
                class="text-xs text-muted-foreground"
            >
                Đang chờ quản trị viên khác duyệt. Người viết hoặc sửa bản này
                không thể tự duyệt.
            </p>

            <div
                v-if="can.unpublish || can.archive"
                class="mt-2 grid gap-2 border-t pt-3"
            >
                <button
                    v-if="can.unpublish"
                    type="button"
                    :disabled="busy"
                    class="inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-muted-foreground hover:bg-accent"
                    @click="
                        post(
                            contentRoutes.unpublish(target).url,
                            {},
                            'Gỡ nội dung này khỏi trang công khai?',
                        )
                    "
                >
                    <EyeOff class="size-4" aria-hidden="true" /> Gỡ xuất bản
                </button>
                <button
                    v-if="can.archive"
                    type="button"
                    :disabled="busy"
                    class="inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-muted-foreground hover:bg-accent"
                    @click="
                        post(
                            contentRoutes.archive(target).url,
                            {},
                            'Lưu trữ nội dung này?',
                        )
                    "
                >
                    <Archive class="size-4" aria-hidden="true" /> Lưu trữ
                </button>
            </div>
        </div>
    </aside>
</template>
