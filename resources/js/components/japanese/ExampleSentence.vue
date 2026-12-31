<script setup lang="ts">
import JaText from '@/components/japanese/JaText.vue';
import type { Example } from '@/types/content';

defineProps<{ example: Example }>();
</script>

<template>
    <div class="space-y-1">
        <JaText
            :text="example.sentence_ja"
            as="p"
            class="text-lg leading-loose"
        />
        <p v-if="example.romaji" class="text-sm text-muted-foreground italic">
            {{ example.romaji }}
        </p>
        <p class="font-semibold">{{ example.translation_vi }}</p>
        <p v-if="example.note_vi" class="text-sm text-muted-foreground">
            {{ example.note_vi }}
        </p>
    </div>
</template>
