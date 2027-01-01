<script setup lang="ts">
import { computed } from 'vue';
import { morae, pitchPattern } from '@/lib/kana';

/** The word in kana with a line over the high beats and a hook where the pitch drops. */
const props = defineProps<{ kana: string; accent: string | null }>();

const beats = computed(() => {
    const parts = morae(props.kana);
    const accent = Number(props.accent);

    if (
        props.accent === null ||
        !Number.isInteger(accent) ||
        accent > parts.length
    ) {
        return [];
    }

    return pitchPattern(parts.length, accent).map((high, i) => ({
        text: parts[i],
        high,
        drop: accent > 0 && i === accent - 1,
    }));
});

const description = computed(() => {
    const accent = Number(props.accent);

    return accent === 0
        ? 'Đọc thấp ở âm đầu, lên cao từ âm thứ hai và không hạ xuống.'
        : accent === 1
          ? 'Đọc cao ở âm đầu, hạ xuống từ âm thứ hai.'
          : `Lên cao từ âm thứ hai, hạ xuống sau âm thứ ${accent}.`;
});
</script>

<template>
    <div v-if="beats.length > 0">
        <p lang="ja" class="font-ja text-2xl font-bold" aria-hidden="true">
            <span
                v-for="(beat, i) in beats"
                :key="i"
                class="inline-block border-highlight px-0.5 pt-1"
                :class="[
                    beat.high
                        ? 'border-t-3'
                        : 'border-t-3 border-t-transparent',
                    beat.drop && 'border-r-3',
                ]"
                >{{ beat.text }}</span
            >
        </p>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ description }}
            <span class="block"
                >Trọng âm do máy ước lượng, chỉ để tham khảo.</span
            >
        </p>
    </div>
</template>
