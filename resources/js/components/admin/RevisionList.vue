<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { formatDateTime } from '@/lib/datetime';
import contentRoutes from '@/routes/admin/content';
import type { RevisionSummary } from '@/types/admin';

defineProps<{ revisions: RevisionSummary[]; empty: string }>();
</script>

<template>
    <p v-if="revisions.length === 0" class="text-sm text-muted-foreground">
        {{ empty }}
    </p>
    <ul v-else class="divide-y">
        <li
            v-for="rev in revisions"
            :key="rev.id"
            class="flex flex-wrap items-center gap-3 py-3"
        >
            <span
                class="rounded-md bg-secondary px-2 py-0.5 text-xs font-semibold text-secondary-foreground"
                >{{ rev.content_type_label }}</span
            >
            <Link
                :href="
                    contentRoutes.edit({
                        type: rev.content_type,
                        id: rev.content_id,
                    }).url
                "
                class="min-w-0 flex-1 truncate font-ja font-bold hover:text-primary hover:underline"
                >{{ rev.label }}</Link
            >
            <StatusBadge
                :status="rev.status"
                :label="`v${rev.version} · ${rev.status_label}`"
            />
            <span class="w-full text-xs text-muted-foreground sm:w-auto">
                {{ rev.editor ?? rev.author ?? '—' }} ·
                {{ formatDateTime(rev.submitted_at ?? rev.updated_at) }}
            </span>
        </li>
    </ul>
</template>
