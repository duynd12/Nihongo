<script setup lang="ts">
import { Handle, Position } from '@xyflow/vue';
import type { NodeProps } from '@xyflow/vue';
import type { DiagramNode, Side } from '../model';
import DiagramNodeCard from './DiagramNodeCard.vue';

/**
 * Custom Vue Flow node: the shared node card, with an invisible, non-connectable
 * handle of each type on every side ("source-right", "target-top", …) so each edge can
 * pick the sides that keep labels apart.
 */
type FlowNodeData = { node: DiagramNode; compact: boolean };

defineProps<NodeProps & { data: FlowNodeData }>();

const sides: [Side, Position][] = [
    ['top', Position.Top],
    ['right', Position.Right],
    ['bottom', Position.Bottom],
    ['left', Position.Left],
];
</script>

<template>
    <div :class="data.compact ? 'w-44' : 'w-52'">
        <template v-for="[side, position] in sides" :key="side">
            <Handle
                :id="`target-${side}`"
                type="target"
                :position="position"
                :connectable="false"
                class="!opacity-0"
            />
            <Handle
                :id="`source-${side}`"
                type="source"
                :position="position"
                :connectable="false"
                class="!opacity-0"
            />
        </template>
        <DiagramNodeCard :node="data.node" class="bg-card" />
    </div>
</template>
