<script setup lang="ts">
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import { roleStyles } from '@/lib/roles';
import { cn } from '@/lib/utils';
import type { DiagramNode } from '../model';
import { useDiagramContext } from '../context';

/**
 * One element as a button. Used by the list view and inside graph nodes, so an element
 * looks the same in both views and is always reachable by keyboard.
 */
const props = withDefaults(
    defineProps<{ node: DiagramNode; compact?: boolean; controls?: string }>(),
    { compact: false, controls: undefined },
);

const { roleLabels, selectedId, relatedIds, select } = useDiagramContext();

const selected = computed(() => selectedId.value === props.node.id);
const state = computed(() => {
    if (selectedId.value === null) {
        return 'idle';
    }
    if (selected.value) {
        return 'selected';
    }

    return relatedIds.value.has(props.node.id) ? 'related' : 'dimmed';
});
</script>

<template>
    <button
        type="button"
        :aria-pressed="selected"
        :aria-controls="controls"
        :data-state="state"
        :class="
            cn(
                'flex w-full flex-col items-start gap-1 rounded-lg border-2 px-3 py-2 text-left transition',
                'focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none',
                node.role
                    ? roleStyles[node.role]
                    : 'border-border bg-background',
                node.optional && 'border-dashed',
                state === 'selected' && 'shadow-md ring-2 ring-primary',
                state === 'related' && 'ring-2 ring-primary/40',
                state === 'dimmed' && 'opacity-45',
                compact ? 'min-w-24' : 'min-w-40',
            )
        "
        @click="select(selected ? null : node.id)"
    >
        <span class="flex flex-wrap items-center gap-1 text-xs font-medium">
            <span v-if="node.role">{{
                roleLabels[node.role] ?? node.role
            }}</span>
            <span
                v-if="node.badge"
                class="rounded bg-foreground/10 px-1.5 py-0.5"
                >{{ node.badge }}</span
            >
        </span>
        <JaText :text="node.ja" class="text-lg leading-loose" />
        <JaText
            v-if="!compact || !node.role"
            :text="node.vi"
            lang="vi"
            class="text-sm"
        />
        <span v-if="node.particle" class="text-xs">
            Trợ từ: <JaText :text="node.particle" />
        </span>
    </button>
</template>
