<script setup lang="ts">
import AudioButton from '@/components/japanese/AudioButton.vue';
import JaText from '@/components/japanese/JaText.vue';
import type { Example } from '@/types/content';

/** `split` puts the translation beside the sentence on wide screens. */
defineProps<{ example: Example; split?: boolean }>();
</script>

<template>
    <div
        :class="
            split
                ? 'grid gap-x-8 gap-y-1 md:grid-cols-[3fr_2fr] md:items-baseline'
                : 'space-y-1'
        "
    >
        <div>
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
            <p
                v-if="example.romaji"
                class="text-sm text-muted-foreground italic"
            >
                {{ example.romaji }}
            </p>
        </div>
        <div>
            <JaText
                :text="example.translation_vi"
                as="p"
                lang="vi"
                class="font-semibold"
            />
            <JaText
                v-if="example.note_vi"
                :text="example.note_vi"
                as="p"
                lang="vi"
                class="mt-1 text-sm text-muted-foreground"
            />
        </div>
    </div>
</template>
