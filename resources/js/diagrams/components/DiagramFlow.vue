<script setup lang="ts">
import { Controls, MarkerType, VueFlow } from '@xyflow/vue';
import type { Edge, Node } from '@xyflow/vue';
import { computed, markRaw } from 'vue';
import '@xyflow/vue/dist/style.css';
import type { DiagramGraph } from '../model';
import { useDiagramContext } from '../context';
import FlowEdge from './FlowEdge.vue';
import FlowNode from './FlowNode.vue';
import FlowViewport from './FlowViewport.vue';

/**
 * Interactive graph view (desktop). Loaded in the browser only, after mount: Vue Flow
 * measures the DOM, so it cannot run during SSR. Nodes are fixed (no dragging or new
 * connections); the learner can pan, zoom with buttons or pinch, and pick elements.
 * Scroll-to-zoom is off so the page still scrolls normally over the diagram. The view is
 * fitted once the nodes have been measured (FlowViewport), not on init, when the
 * container may not have its size yet.
 */
const props = defineProps<{
    graph: DiagramGraph;
    resetToken: number;
    label: string;
}>();

const { selectedId } = useDiagramContext();

const nodeTypes = { term: markRaw(FlowNode) };
const edgeTypes = { labelled: markRaw(FlowEdge) };

const nodes = computed<Node[]>(() =>
    props.graph.nodes.map((node) => {
        const placement = props.graph.placement[node.id];

        return {
            id: node.id,
            type: 'term',
            position: { x: placement.x, y: placement.y },
            data: { node, compact: props.graph.compact ?? false },
        };
    }),
);

const edges = computed<Edge[]>(() =>
    props.graph.edges.map((edge) => {
        const touchesSelection =
            selectedId.value !== null &&
            (edge.source === selectedId.value ||
                edge.target === selectedId.value);

        return {
            id: edge.id,
            type: 'labelled',
            source: edge.source,
            target: edge.target,
            sourceHandle: `source-${edge.sourceSide ?? props.graph.placement[edge.source].source}`,
            targetHandle: `target-${edge.targetSide ?? props.graph.placement[edge.target].target}`,
            markerEnd: { type: MarkerType.ArrowClosed, width: 16, height: 16 },
            data: {
                kind: edge.kind,
                label: edge.label,
                ja: edge.ja,
                labelEnd: edge.labelEnd,
                state:
                    selectedId.value === null
                        ? 'idle'
                        : touchesSelection
                          ? 'active'
                          : 'dimmed',
            },
        };
    }),
);

/** Padding in pixels. Never shrink cards below a readable size; wide diagrams are panned instead. */
const fitOptions = { padding: 20, minZoom: 0.75, maxZoom: 1 };

const ariaLabels = {
    'controls.ariaLabel': 'Điều khiển sơ đồ',
    'controls.zoomIn.ariaLabel': 'Phóng to',
    'controls.zoomOut.ariaLabel': 'Thu nhỏ',
    'controls.fitView.ariaLabel': 'Vừa khung',
};
</script>

<template>
    <div class="nv-flow h-full w-full" role="group" :aria-label="label">
        <!-- Sized inline: the flow measures itself before its async CSS chunk applies. -->
        <VueFlow
            :style="{ width: '100%', height: '100%' }"
            :nodes="nodes"
            :edges="edges"
            :node-types="nodeTypes"
            :edge-types="edgeTypes"
            :nodes-draggable="false"
            :nodes-connectable="false"
            :elements-selectable="false"
            :nodes-focusable="false"
            :edges-focusable="false"
            :zoom-on-scroll="false"
            :zoom-on-double-click="false"
            :prevent-scrolling="false"
            :min-zoom="0.4"
            :max-zoom="2"
            :aria-label-config="ariaLabels"
        >
            <FlowViewport :reset-token="resetToken" :fit-options="fitOptions" />
            <Controls :show-interactive="false" position="top-right" />
        </VueFlow>
    </div>
</template>

<style>
.nv-flow .vue-flow__node {
    cursor: default;
}
/* One row in the corner, above the cards instead of over the last one. */
.nv-flow .vue-flow__controls {
    display: flex;
    flex-direction: row;
}
.nv-flow .vue-flow__controls-button {
    width: 32px;
    height: 32px;
}
</style>
