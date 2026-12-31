<script setup lang="ts">
import JaText from '@/components/japanese/JaText.vue';

/** Japanese text input with a live furigana preview for {漢字|かんじ} markup. */
withDefaults(
    defineProps<{
        id: string;
        multiline?: boolean;
        invalid?: boolean;
        describedby?: string;
        maxlength?: number;
    }>(),
    {
        multiline: false,
        invalid: false,
        describedby: undefined,
        maxlength: 500,
    },
);

const value = defineModel<string | null>({ required: true });
</script>

<template>
    <div class="grid gap-1.5">
        <textarea
            v-if="multiline"
            :id="id"
            v-model="value"
            lang="ja"
            rows="2"
            class="field-control font-ja"
            :maxlength="maxlength"
            :aria-invalid="invalid"
            :aria-describedby="describedby"
        />
        <input
            v-else
            :id="id"
            v-model="value"
            lang="ja"
            class="field-control font-ja"
            :maxlength="maxlength"
            :aria-invalid="invalid"
            :aria-describedby="describedby"
        />
        <p
            v-if="value && value.includes('{')"
            class="rounded-md bg-secondary/60 px-3 py-1.5 text-base"
            aria-label="Xem trước furigana"
        >
            <JaText :text="value" />
        </p>
    </div>
</template>
