<script setup lang="ts">
/** Label + control + hint + error, with ids wired for screen readers. */
defineProps<{
    id: string;
    label: string;
    error?: string;
    hint?: string;
    required?: boolean;
}>();
</script>

<template>
    <div class="grid content-start gap-1.5">
        <label :for="id" class="text-sm font-semibold">
            {{ label }}
            <span v-if="required" class="text-destructive" aria-hidden="true"
                >*</span
            >
        </label>
        <slot
            :describedby="
                [error ? `${id}-error` : '', hint ? `${id}-hint` : '']
                    .filter(Boolean)
                    .join(' ') || undefined
            "
            :invalid="Boolean(error)"
        />
        <p v-if="hint" :id="`${id}-hint`" class="text-xs text-muted-foreground">
            {{ hint }}
        </p>
        <p
            v-if="error"
            :id="`${id}-error`"
            class="text-sm font-medium text-destructive"
        >
            {{ error }}
        </p>
    </div>
</template>
