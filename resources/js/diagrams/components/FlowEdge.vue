<script setup lang="ts">
import { BaseEdge, EdgeLabelRenderer, getSmoothStepPath } from '@xyflow/vue';
import type { EdgeProps } from '@xyflow/vue';
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import type { EdgeKind } from '../model';

/**
 * Custom edge: a smooth-step path with a two-line label (Japanese marker + Vietnamese
 * meaning). Benefit and sequence edges are animated unless the user prefers reduced
 * motion (see the CSS below).
 */
type FlowEdgeData = {
    kind: EdgeKind;
    label?: string;
    ja?: string;
    labelEnd?: 'source' | 'target';
    state: 'idle' | 'active' | 'dimmed';
};

const props = defineProps<EdgeProps & { data: FlowEdgeData }>();

/** Cards of one row differ a little in height: keep the arrow straight instead of stepped. */
const startY = computed(() =>
    props.sourcePosition === 'right' &&
    Math.abs(props.targetY - props.sourceY) < 24
        ? props.targetY
        : props.sourceY,
);

const path = computed(() =>
    getSmoothStepPath({
        sourceX: props.sourceX,
        sourceY: startY.value,
        sourcePosition: props.sourcePosition,
        targetX: props.targetX,
        targetY: props.targetY,
        targetPosition: props.targetPosition,
        borderRadius: 12,
        offset: 28,
    }),
);

const animated = computed(
    () => props.data.kind === 'benefit' || props.data.kind === 'sequence',
);

/** Between two cards in one row the label wraps to fit the gap, or the cards would cover its ends. */
const labelWidth = computed(() =>
    props.sourcePosition === 'right' && props.targetX > props.sourceX
        ? `${Math.max(props.targetX - props.sourceX - 24, 96)}px`
        : undefined,
);

const labelX = computed(() => {
    if (props.data.labelEnd === undefined) {
        return path.value[1];
    }

    return props.data.labelEnd === 'source' ? props.sourceX : props.targetX;
});
</script>

<template>
    <BaseEdge
        :id="id"
        :path="path[0]"
        :marker-end="markerEnd"
        :class="[
            'nv-edge',
            `nv-edge--${data.kind}`,
            `nv-edge--${data.state}`,
            { 'nv-edge--animated': animated },
        ]"
    />
    <EdgeLabelRenderer v-if="data.label || data.ja">
        <div
            class="nodrag nopan pointer-events-none absolute w-max rounded-md border bg-background/95 px-2 py-0.5 text-center text-sm leading-snug shadow-sm transition-opacity"
            :class="{ 'opacity-40': data.state === 'dimmed' }"
            :style="{
                transform: `translate(-50%, -50%) translate(${labelX}px, ${path[2]}px)`,
                maxWidth: labelWidth,
            }"
        >
            <JaText v-if="data.ja" :text="data.ja" class="block font-medium" />
            <span v-if="data.label" class="block text-muted-foreground">{{
                data.label
            }}</span>
        </div>
    </EdgeLabelRenderer>
</template>

<style>
.nv-edge {
    stroke: var(--muted-foreground);
    stroke-width: 1.5;
    transition: opacity 150ms;
}
.nv-edge--benefit {
    stroke: var(--primary);
    stroke-width: 2.5;
}
.nv-edge--active {
    stroke: var(--primary);
    stroke-width: 2.5;
}
.nv-edge--dimmed {
    opacity: 0.25;
}
.nv-edge--animated {
    stroke-dasharray: 6 4;
    animation: nv-edge-flow 1s linear infinite;
}
@keyframes nv-edge-flow {
    to {
        stroke-dashoffset: -10;
    }
}
@media (prefers-reduced-motion: reduce) {
    .nv-edge--animated {
        animation: none;
    }
}
</style>
