<script setup lang="ts">
import { computed } from 'vue';
import {
    activityLevel,
    heatmapWeeks,
    shortDate,
    weekdayLabel,
} from '@/lib/progress';
import type { ActivityDay } from '@/types/progress';

/** Study days as a GitHub-style grid: one column per week, Monday at the top. */
const props = defineProps<{ days: ActivityDay[] }>();

const weeks = computed(() => heatmapWeeks(props.days));
const activeDays = computed(() => props.days.filter((d) => d.total > 0).length);

const levelClass = [
    'bg-muted',
    'bg-primary/25',
    'bg-primary/50',
    'bg-primary/75',
    'bg-primary',
];

function title(day: ActivityDay): string {
    return `${shortDate(day.date)}: ${day.total > 0 ? `${day.total} hoạt động` : 'chưa học'}`;
}
</script>

<template>
    <figure>
        <div
            class="flex gap-1 overflow-x-auto pb-1"
            role="img"
            :aria-label="`Đã học ${activeDays} trên ${days.length} ngày gần đây`"
        >
            <div
                class="mr-1 grid grid-rows-7 gap-1 text-[10px] leading-3 text-muted-foreground"
                aria-hidden="true"
            >
                <span v-for="w in 7" :key="w" class="h-3.5">{{
                    w % 2 === 1 ? weekdayLabel(w - 1) : ''
                }}</span>
            </div>
            <div
                v-for="(week, i) in weeks"
                :key="i"
                class="grid grid-rows-7 gap-1"
            >
                <span
                    v-for="(day, j) in week"
                    :key="day?.date ?? `pad-${j}`"
                    class="size-3.5 rounded-[4px]"
                    :class="[
                        day ? levelClass[activityLevel(day.total)] : '',
                        day?.today ? 'ring-2 ring-highlight ring-offset-1' : '',
                    ]"
                    :title="day ? title(day) : undefined"
                />
            </div>
        </div>
        <figcaption
            class="mt-2 flex items-center justify-end gap-1 text-xs text-muted-foreground"
        >
            Ít
            <span
                v-for="c in levelClass"
                :key="c"
                class="size-3 rounded-[3px]"
                :class="c"
                aria-hidden="true"
            />
            Nhiều
        </figcaption>
    </figure>
</template>
