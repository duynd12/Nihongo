<script setup lang="ts">
import { Mic, Square } from '@lucide/vue';
import AudioButton from '@/components/japanese/AudioButton.vue';
import { useRecorder } from '@/composables/useRecorder';

/** Listen to the model, record yourself, play both and compare. */
defineProps<{ sampleUrl: string }>();

const { url, recording, error, start, stop } = useRecorder();
</script>

<template>
    <div>
        <ol class="grid gap-3 sm:grid-cols-3">
            <li class="rounded-2xl bg-secondary/60 p-4">
                <p class="font-bold">1. Nghe mẫu</p>
                <div class="mt-3 flex gap-2">
                    <AudioButton :src="sampleUrl" label="Nghe giọng mẫu" />
                    <AudioButton
                        :src="sampleUrl"
                        slow
                        label="Nghe giọng mẫu, đọc chậm"
                    />
                </div>
            </li>
            <li class="rounded-2xl bg-secondary/60 p-4">
                <p class="font-bold">2. Đọc theo</p>
                <button
                    type="button"
                    class="mt-3 inline-flex min-h-11 items-center gap-2 rounded-full px-4 font-semibold focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                    :class="
                        recording
                            ? 'bg-destructive text-white'
                            : 'bg-primary text-primary-foreground hover:bg-primary/90'
                    "
                    @click="recording ? stop() : start()"
                >
                    <component
                        :is="recording ? Square : Mic"
                        class="size-4"
                        :class="{ 'motion-safe:animate-pulse': recording }"
                        aria-hidden="true"
                    />
                    {{ recording ? 'Dừng' : url ? 'Thu lại' : 'Thu âm' }}
                </button>
            </li>
            <li class="rounded-2xl bg-secondary/60 p-4">
                <p class="font-bold">3. Nghe lại mình</p>
                <div class="mt-3 flex min-h-11 items-center">
                    <AudioButton
                        v-if="url"
                        :key="url"
                        :src="url"
                        autoplay
                        label="Nghe giọng của bạn"
                    />
                    <p v-else class="text-sm text-muted-foreground">
                        {{ recording ? 'Đang thu…' : 'Chưa có bản thu' }}
                    </p>
                </div>
            </li>
        </ol>
        <p
            v-if="error"
            role="alert"
            class="mt-3 text-sm font-semibold text-destructive-foreground"
        >
            {{ error }}
        </p>
        <p class="mt-3 text-sm text-muted-foreground">
            Bản thu chỉ nằm trên máy bạn, không gửi đi đâu.
        </p>
    </div>
</template>
