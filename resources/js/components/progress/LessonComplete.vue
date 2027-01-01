<script setup lang="ts">
import { CircleCheckBig, Flag } from '@lucide/vue';
import { ref } from 'vue';
import { postJson } from '@/lib/http';

/** "I finished this lesson" toggle at the end of a lesson page (learners only). */
const props = defineProps<{
    progress: { completed: boolean; complete_url: string };
    lessonNumber: number;
}>();

const completed = ref(props.progress.completed);
const busy = ref(false);
const error = ref<string | null>(null);

async function toggle() {
    if (busy.value) {
        return;
    }

    busy.value = true;
    error.value = null;
    try {
        const result = await postJson<{ completed: boolean }>(
            props.progress.complete_url,
            { completed: !completed.value },
        );
        completed.value = result.completed;
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <section
        aria-live="polite"
        class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border-2 p-5"
        :class="
            completed
                ? 'border-success/40 bg-success/5'
                : 'border-primary/20 bg-primary/5'
        "
    >
        <div class="flex items-center gap-3">
            <CircleCheckBig
                v-if="completed"
                class="size-7 shrink-0 text-success"
                aria-hidden="true"
            />
            <Flag
                v-else
                class="size-7 shrink-0 text-primary"
                aria-hidden="true"
            />
            <p class="text-sm">
                <template v-if="completed"
                    >Bạn đã <b class="text-success">học xong</b> bài
                    {{ lessonNumber }}.</template
                >
                <template v-else
                    >Học xong <b>bài {{ lessonNumber }}</b> rồi? Đánh dấu để
                    theo dõi tiến độ.</template
                >
            </p>
        </div>
        <button
            type="button"
            :disabled="busy"
            :aria-pressed="completed"
            class="rounded-xl px-4 py-2 text-sm font-bold transition disabled:opacity-60"
            :class="
                completed
                    ? 'text-muted-foreground hover:bg-muted'
                    : 'bg-primary text-primary-foreground shadow-sm hover:bg-primary/90'
            "
            @click="toggle"
        >
            {{ completed ? 'Bỏ đánh dấu' : 'Đánh dấu đã học xong' }}
        </button>
        <p v-if="error" role="alert" class="w-full text-sm text-destructive">
            {{ error }}
        </p>
    </section>
</template>
