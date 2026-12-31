<script setup lang="ts">
import { computed } from 'vue';
import { useFurigana } from '@/composables/useFurigana';
import { parseFurigana } from '@/lib/furigana';

/**
 * Renders Japanese text with furigana markup ("{漢字|かんじ}") as <ruby>. Built from
 * parsed segments (no v-html), so content can never inject markup.
 */
type Props = {
    text: string;
    as?: string;
    /** Force readings on or off; defaults to the learner's global setting. */
    furigana?: boolean;
};

const props = withDefaults(defineProps<Props>(), {
    as: 'span',
    furigana: undefined,
});

const { visible } = useFurigana();
const segments = computed(() => parseFurigana(props.text));
const showReadings = computed(() => props.furigana ?? visible.value);
</script>

<template>
    <component :is="as" lang="ja" class="font-ja">
        <template v-for="(segment, index) in segments" :key="index">
            <ruby v-if="segment.reading !== null"
                >{{ segment.text }}<rp>(</rp
                ><rt :class="{ invisible: !showReadings }">{{
                    segment.reading
                }}</rt><rp>)</rp></ruby
            >
            <template v-else>{{ segment.text }}</template>
        </template>
    </component>
</template>
