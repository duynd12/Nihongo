<script setup lang="ts">
import { ref, watch } from 'vue';

/** A list of short texts edited as one textarea, one item per line (order kept). */
const props = defineProps<{ id: string; rows?: number; japanese?: boolean }>();
const model = defineModel<string[]>({ required: true });

const text = ref((model.value ?? []).join('\n'));

watch(text, (value) => {
    model.value = value
        .split('\n')
        .map((line) => line.trim())
        .filter((line) => line !== '');
});
watch(model, (value) => {
    if (
        (value ?? []).join('\n') !==
        text.value
            .split('\n')
            .map((l) => l.trim())
            .filter(Boolean)
            .join('\n')
    ) {
        text.value = (value ?? []).join('\n');
    }
});
</script>

<template>
    <textarea
        :id="props.id"
        v-model="text"
        :rows="rows ?? 3"
        :lang="japanese ? 'ja' : undefined"
        spellcheck="false"
        class="field-control"
        :class="{ 'font-ja': japanese }"
    />
</template>
