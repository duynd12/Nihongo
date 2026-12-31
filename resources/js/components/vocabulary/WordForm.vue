<script setup lang="ts">
/** A word as learners read it: kanji with its kana reading above, or kana alone. */
withDefaults(
    defineProps<{
        kanji: string | null;
        kana: string;
        showReading?: boolean;
    }>(),
    { showReading: true },
);
</script>

<template>
    <ruby v-if="kanji && showReading" lang="ja" class="font-ja"
        >{{ kanji }}<rp>(</rp><rt>{{ kana }}</rt><rp>)</rp></ruby
    >
    <span v-else lang="ja" class="font-ja">{{ kanji ?? kana }}</span>
</template>
