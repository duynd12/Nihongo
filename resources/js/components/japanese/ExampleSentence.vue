<script setup lang="ts">
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import type { Example } from '@/types/content';

defineProps<{ example: Example }>();
</script>

<template>
    <div class="space-y-1">
        <div class="flex items-start gap-2">
            <JaText
                :text="example.sentence_ja"
                as="p"
                class="min-w-0 flex-1 text-xl leading-loose"
            />
            <AudioButton
                v-if="example.audio"
                :src="example.audio.url"
                label="Nghe câu ví dụ"
                class="mt-1"
            />
        </div>
        <p v-if="example.romaji" class="text-sm text-muted-foreground italic">
            {{ example.romaji }}
        </p>
        <p class="font-semibold">{{ example.translation_vi }}</p>
        <p v-if="example.note_vi" class="text-sm text-muted-foreground">
            {{ example.note_vi }}
        </p>
    </div>
</template>
