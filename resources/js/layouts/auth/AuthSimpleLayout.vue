<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-secondary/40 p-6 md:p-10"
    >
        <div class="w-full max-w-sm">
            <Link
                :href="home()"
                class="mb-6 flex items-center justify-center gap-2.5 font-bold tracking-tight"
            >
                <span
                    class="grid size-9 place-items-center rounded-lg bg-primary font-ja text-lg text-primary-foreground shadow-sm"
                    aria-hidden="true"
                    >日</span
                >
                <span class="text-lg"
                    >Nihongo <span class="text-primary">Visual</span></span
                >
            </Link>
            <div
                class="flex flex-col gap-8 rounded-3xl border bg-card p-6 shadow-sm md:p-8"
            >
                <div class="space-y-2 text-center">
                    <h1 class="text-2xl font-bold">{{ title }}</h1>
                    <p class="text-sm text-muted-foreground">
                        {{ description }}
                    </p>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
