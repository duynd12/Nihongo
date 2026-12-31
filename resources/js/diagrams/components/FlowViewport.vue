<script setup lang="ts">
import { useVueFlow } from '@xyflow/vue';
import { watch } from 'vue';

/**
 * Lives inside <VueFlow> so it can reach the viewport. Fits the view once the nodes
 * have been measured, and again whenever the host asks for a reset.
 */
const props = defineProps<{
    resetToken: number;
    fitOptions: { padding: number; minZoom: number; maxZoom: number };
}>();

const { fitView, onNodesInitialized } = useVueFlow();

onNodesInitialized(() => fitView(props.fitOptions));

watch(
    () => props.resetToken,
    () => fitView({ ...props.fitOptions, duration: 300 }),
);
</script>

<template>
    <span hidden />
</template>
