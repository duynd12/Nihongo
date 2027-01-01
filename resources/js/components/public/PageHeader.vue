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
    <header class="-mx-4 rounded-2xl bg-secondary px-5 py-5 md:px-7 md:py-6">
        <p
            v-if="eyebrow || $slots.eyebrow"
            class="inline-flex flex-wrap items-center gap-2 text-sm font-semibold text-primary"
        >
            <slot name="eyebrow">{{ eyebrow }}</slot>
        </p>
        <h1
            class="mt-1 text-2xl leading-tight font-bold tracking-tight md:text-3xl"
        >
            <slot name="title">{{ title }}</slot>
        </h1>
        <JaText
            v-if="subtitleJa"
            :text="subtitleJa"
            as="p"
            class="mt-1 text-lg leading-loose font-medium text-secondary-foreground"
        />
        <JaText
            v-if="description"
            :text="description"
            as="p"
            lang="vi"
            class="mt-2 max-w-[68ch] text-foreground/85 has-[ruby]:leading-loose"
        />
        <slot />
    </header>
</template>
