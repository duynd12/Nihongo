<script setup lang="ts">
import JaText from '@/components/japanese/JaText.vue';

/** Tinted page header shared by public pages: eyebrow, bold title, Japanese subtitle. */
defineProps<{
    eyebrow?: string;
    title: string;
    /** Japanese subtitle; furigana markup allowed. */
    subtitleJa?: string | null;
    description?: string | null;
}>();
</script>

<template>
    <header class="-mx-4 rounded-3xl bg-secondary/50 px-6 py-7 md:px-8 md:py-9">
        <p
            v-if="eyebrow || $slots.eyebrow"
            class="inline-flex flex-wrap items-center gap-2 text-sm font-semibold text-primary"
        >
            <slot name="eyebrow">{{ eyebrow }}</slot>
        </p>
        <h1
            class="mt-2 text-3xl leading-tight font-bold tracking-tight md:text-4xl"
        >
            <slot name="title">{{ title }}</slot>
        </h1>
        <JaText
            v-if="subtitleJa"
            :text="subtitleJa"
            as="p"
            class="mt-2 text-2xl font-semibold text-secondary-foreground"
        />
        <p
            v-if="description"
            class="mt-3 max-w-2xl text-lg text-muted-foreground"
        >
            {{ description }}
        </p>
        <slot />
    </header>
</template>
