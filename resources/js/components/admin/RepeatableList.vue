<script setup lang="ts" generic="T extends Record<string, unknown>">
import { ArrowDown, ArrowUp, Plus, Trash2 } from '@lucide/vue';

/**
 * An ordered list of rows (examples, mistakes, rules…). Order matters: it becomes
 * sort_order on the public page.
 */
const props = defineProps<{
    title: string;
    addLabel: string;
    newItem: () => T;
    description?: string;
    error?: string;
    max?: number;
}>();

const items = defineModel<T[]>({ required: true });

function add(): void {
    items.value = [...items.value, props.newItem()];
}

function remove(index: number): void {
    items.value = items.value.filter((_, i) => i !== index);
}

function move(index: number, offset: -1 | 1): void {
    const next = [...items.value];
    const target = index + offset;
    [next[index], next[target]] = [next[target]!, next[index]!];
    items.value = next;
}
</script>

<template>
    <fieldset class="grid gap-3">
        <legend class="mb-1 flex w-full items-baseline justify-between gap-3">
            <span class="text-base font-bold"
                >{{ title }}
                <span class="font-normal text-muted-foreground"
                    >({{ items.length }})</span
                ></span
            >
        </legend>
        <p v-if="description" class="-mt-1 text-sm text-muted-foreground">
            {{ description }}
        </p>
        <p v-if="error" class="text-sm font-medium text-destructive">
            {{ error }}
        </p>

        <ol class="grid gap-3">
            <li
                v-for="(item, index) in items"
                :key="index"
                class="rounded-xl border bg-card p-4"
            >
                <div class="mb-3 flex items-center justify-between gap-2">
                    <span
                        class="grid size-7 place-items-center rounded-lg bg-secondary text-xs font-bold text-secondary-foreground"
                        >{{ index + 1 }}</span
                    >
                    <div class="flex gap-1">
                        <button
                            type="button"
                            class="rounded-md p-1.5 hover:bg-accent disabled:opacity-30"
                            :disabled="index === 0"
                            :aria-label="`Đưa mục ${index + 1} lên`"
                            @click="move(index, -1)"
                        >
                            <ArrowUp class="size-4" />
                        </button>
                        <button
                            type="button"
                            class="rounded-md p-1.5 hover:bg-accent disabled:opacity-30"
                            :disabled="index === items.length - 1"
                            :aria-label="`Đưa mục ${index + 1} xuống`"
                            @click="move(index, 1)"
                        >
                            <ArrowDown class="size-4" />
                        </button>
                        <button
                            type="button"
                            class="rounded-md p-1.5 text-destructive hover:bg-destructive/10"
                            :aria-label="`Xoá mục ${index + 1}`"
                            @click="remove(index)"
                        >
                            <Trash2 class="size-4" />
                        </button>
                    </div>
                </div>
                <slot :item="item" :index="index" />
            </li>
        </ol>

        <button
            v-if="max === undefined || items.length < max"
            type="button"
            class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-dashed border-primary/50 px-3 py-2 text-sm font-semibold text-primary hover:bg-secondary"
            @click="add"
        >
            <Plus class="size-4" aria-hidden="true" />
            {{ addLabel }}
        </button>
    </fieldset>
</template>
