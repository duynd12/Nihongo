<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import { ref } from 'vue';
import Pagination from '@/components/admin/Pagination.vue';
import { formatDateTime } from '@/lib/datetime';
import { index as usersIndex, role as roleRoute } from '@/routes/admin/users';
import type { Option, PageMeta } from '@/types/admin';

type UserRow = {
    id: number;
    name: string;
    email: string;
    role: string | null;
    verified: boolean;
    created_at: string | null;
    is_self: boolean;
};

const props = defineProps<{
    users: UserRow[];
    meta: PageMeta;
    roles: Option<string>[];
    filters: { q: string };
}>();

const q = ref(props.filters.q);

function search(): void {
    router.get(
        usersIndex().url,
        { q: q.value || undefined },
        { preserveState: true, replace: true },
    );
}

function changeRole(user: UserRow, event: Event): void {
    const select = event.target as HTMLSelectElement;
    const label = props.roles.find((r) => r.value === select.value)?.label;

    if (!window.confirm(`Đổi vai trò của ${user.name} thành "${label}"?`)) {
        select.value = user.role ?? '';

        return;
    }

    router.put(
        roleRoute(user.id).url,
        { role: select.value },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Người dùng – CMS" />

    <div class="mx-auto grid w-full max-w-6xl gap-6 p-4 md:p-6">
        <header>
            <p class="text-sm font-semibold text-primary">Quản trị</p>
            <h1 class="text-2xl font-bold">Người dùng và vai trò</h1>
            <p class="text-sm text-muted-foreground">
                <b class="text-foreground">Biên tập viên</b> soạn và gửi duyệt
                nội dung. <b class="text-foreground">Quản trị viên</b> duyệt,
                xuất bản và quản lý người dùng.
            </p>
        </header>

        <form
            class="flex gap-3 rounded-2xl border bg-card p-4"
            role="search"
            @submit.prevent="search"
        >
            <label for="q" class="sr-only">Tìm người dùng</label>
            <input
                id="q"
                v-model="q"
                type="search"
                placeholder="Tên hoặc email"
                class="field-control flex-1"
            />
            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold hover:border-primary hover:text-primary"
            >
                <Search class="size-4" aria-hidden="true" /> Tìm
            </button>
        </form>

        <div class="overflow-x-auto rounded-2xl border bg-card shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-secondary/60 text-left">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-bold">
                            Người dùng
                        </th>
                        <th
                            scope="col"
                            class="hidden px-4 py-3 font-bold md:table-cell"
                        >
                            Tham gia
                        </th>
                        <th scope="col" class="px-4 py-3 font-bold">Vai trò</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="user in users" :key="user.id">
                        <td class="px-4 py-3">
                            <p class="font-bold">
                                {{ user.name }}
                                <span
                                    v-if="user.is_self"
                                    class="text-xs font-semibold text-primary"
                                    >(bạn)</span
                                >
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ user.email }}
                                <span
                                    v-if="!user.verified"
                                    class="text-highlight"
                                    >· chưa xác minh email</span
                                >
                            </p>
                        </td>
                        <td
                            class="hidden px-4 py-3 text-muted-foreground md:table-cell"
                        >
                            {{ formatDateTime(user.created_at) }}
                        </td>
                        <td class="px-4 py-3">
                            <label :for="`role-${user.id}`" class="sr-only"
                                >Vai trò của {{ user.name }}</label
                            >
                            <select
                                :id="`role-${user.id}`"
                                :value="user.role ?? ''"
                                :disabled="user.is_self"
                                class="field-control w-auto"
                                @change="changeRole(user, $event)"
                            >
                                <option v-if="!user.role" value="" disabled>
                                    Chưa có
                                </option>
                                <option
                                    v-for="r in roles"
                                    :key="r.value"
                                    :value="r.value"
                                >
                                    {{ r.label }}
                                </option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :meta="meta" />
    </div>
</template>
