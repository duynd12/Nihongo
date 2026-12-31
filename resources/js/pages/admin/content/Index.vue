<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, Search } from '@lucide/vue';
import { ref } from 'vue';
import Pagination from '@/components/admin/Pagination.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDateTime } from '@/lib/datetime';
import contentRoutes from '@/routes/admin/content';
import type {
    ContentListItem,
    ContentTypeKey,
    Option,
    PageMeta,
} from '@/types/admin';

const props = defineProps<{
    type: { value: ContentTypeKey; label: string };
    items: ContentListItem[];
    meta: PageMeta;
    filters: { q: string; status: string | null };
    statuses: Option<string>[];
    can_create: boolean;
}>();

const q = ref(props.filters.q);
const status = ref(props.filters.status ?? '');

function search(): void {
    router.get(
        contentRoutes.index(props.type.value).url,
        { q: q.value || undefined, status: status.value || undefined },
        { preserveState: true, replace: true },
    );
}
</script>

<template>
    <Head :title="`${type.label} – CMS`" />

    <div class="mx-auto grid w-full max-w-6xl gap-6 p-4 md:p-6">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-primary">
                    Quản lý nội dung
                </p>
                <h1 class="text-2xl font-bold">{{ type.label }}</h1>
            </div>
            <Link
                v-if="can_create"
                :href="contentRoutes.create(type.value).url"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
            >
                <Plus class="size-4" aria-hidden="true" /> Thêm mới
            </Link>
        </header>

        <form
            class="flex flex-wrap gap-3 rounded-2xl border bg-card p-4"
            role="search"
            @submit.prevent="search"
        >
            <label for="q" class="sr-only">Tìm kiếm</label>
            <input
                id="q"
                v-model="q"
                type="search"
                placeholder="Tìm theo tiếng Nhật, nghĩa, slug…"
                class="field-control min-w-56 flex-1"
            />
            <label for="status" class="sr-only">Trạng thái</label>
            <select
                id="status"
                v-model="status"
                class="field-control w-auto"
                @change="search"
            >
                <option value="">Mọi trạng thái</option>
                <option v-for="s in statuses" :key="s.value" :value="s.value">
                    {{ s.label }}
                </option>
            </select>
            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold hover:border-primary hover:text-primary"
            >
                <Search class="size-4" aria-hidden="true" /> Tìm
            </button>
        </form>

        <div class="overflow-hidden rounded-2xl border bg-card shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-secondary/60 text-left">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Nội dung
                        </th>
                        <th
                            scope="col"
                            class="hidden px-4 py-3 font-bold md:table-cell"
                        >
                            Thuộc
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Công khai
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Bản đang sửa
                        </th>
                        <th
                            scope="col"
                            class="hidden px-4 py-3 font-bold lg:table-cell"
                        >
                            Cập nhật
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-if="items.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-8 text-center text-muted-foreground"
                        >
                            Không có nội dung nào khớp bộ lọc.
                        </td>
                    </tr>
                    <tr
                        v-for="item in items"
                        :key="item.id"
                        class="hover:bg-secondary/30"
                    >
                        <td class="px-4 py-3">
                            <Link
                                :href="
                                    contentRoutes.edit({
                                        type: type.value,
                                        id: item.id,
                                    }).url
                                "
                                class="font-ja font-bold text-foreground hover:text-primary hover:underline"
                                >{{ item.label }}</Link
                            >
                        </td>
                        <td
                            class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                        >
                            {{ item.context || '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <StatusBadge
                                :status="item.status"
                                :label="item.status_label"
                            />
                        </td>
                        <td class="px-4 py-3">
                            <StatusBadge
                                v-if="item.open_revision"
                                :status="item.open_revision.status"
                                :label="`v${item.open_revision.version} · ${item.open_revision.status_label}`"
                            />
                            <span v-else class="text-muted-foreground">—</span>
                        </td>
                        <td
                            class="hidden px-4 py-3 text-muted-foreground lg:table-cell"
                        >
                            {{ formatDateTime(item.updated_at) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :meta="meta" />
    </div>
</template>
