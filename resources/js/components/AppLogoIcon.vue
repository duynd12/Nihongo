<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <!-- Brand mark: 日 ("day / Japan"), the same glyph as the public header logo. -->
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 40 40"
        :class="className"
        v-bind="$attrs"
        aria-hidden="true"
    >
        <text
            x="20"
            y="21"
            fill="currentColor"
            font-size="30"
            font-weight="700"
            text-anchor="middle"
            dominant-baseline="central"
        >
            日
        </text>
    </svg>
</template>
