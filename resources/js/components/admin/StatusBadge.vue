<script setup lang="ts">
import { computed } from 'vue';
import type { ContentStatus, RevisionStatus } from '@/types/admin';

const props = defineProps<{
    status: ContentStatus | RevisionStatus;
    label: string;
}>();

/** Each workflow state has one colour everywhere in the CMS. */
const styles: Record<ContentStatus | RevisionStatus, string> = {
    draft: 'bg-muted text-muted-foreground ring-border',
    pending_review: 'bg-highlight-soft text-foreground ring-highlight/40',
    rejected: 'bg-destructive/10 text-destructive ring-destructive/30',
    published: 'bg-success/10 text-success ring-success/30',
    superseded: 'bg-muted text-muted-foreground ring-border',
    archived: 'bg-muted text-muted-foreground ring-border line-through',
};

const classes = computed(() => styles[props.status]);
</script>

<template>
    <span
        :class="[
            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap ring-1 ring-inset',
            classes,
        ]"
        :data-status="status"
        >{{ label }}</span
    >
</template>
