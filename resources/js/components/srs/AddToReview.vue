<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BookmarkCheck, BookmarkMinus, BookmarkPlus } from '@lucide/vue';
import { computed, ref } from 'vue';
import { postJson } from '@/lib/http';
import { login } from '@/routes';
import type { DeckStatus } from '@/types/srs';

/**
 * "Add to review" for a lesson or a word. Guests get a sign-in link instead: the
 * review schedule is personal.
 */
const props = defineProps<{
    review: DeckStatus | null;
    /** Number of words this adds (1 for a word page). */
    total: number;
}>();

const inDeck = ref(Number(props.review?.in_deck ?? 0));
const busy = ref(false);
const error = ref<string | null>(null);
const complete = computed(() => inDeck.value >= props.total);

async function add() {
    await send(props.review?.add_url, 'POST');
}

// Removing keeps the word's history: adding it again resumes where it was.
async function remove() {
    await send(props.review?.remove_url, 'DELETE');
}

async function send(url: string | undefined, method: 'POST' | 'DELETE') {
    if (!url || busy.value) {
        return;
    }

    busy.value = true;
    error.value = null;
    try {
        const result = await postJson<{ in_deck: number }>(url, {}, method);
        inDeck.value = result.in_deck;
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <div class="flex flex-wrap items-center gap-3">
        <template v-if="review">
            <button
                v-if="!complete"
                type="button"
                :disabled="busy"
                class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-bold text-primary-foreground shadow-sm transition hover:bg-primary/90 disabled:opacity-60"
                @click="add"
            >
                <BookmarkPlus class="size-4" aria-hidden="true" />
                {{
                    total === 1
                        ? 'Thêm vào ôn tập'
                        : inDeck > 0
                          ? `Thêm ${total - inDeck} từ còn lại vào ôn tập`
                          : `Thêm ${total} từ vào ôn tập`
                }}
            </button>
            <span
                v-else
                role="status"
                class="inline-flex items-center gap-2 rounded-xl bg-success/10 px-4 py-2 text-sm font-bold text-success"
            >
                <BookmarkCheck class="size-4" aria-hidden="true" />
                {{
                    total === 1
                        ? 'Đã có trong ôn tập'
                        : 'Cả bài đã có trong ôn tập'
                }}
            </span>
            <button
                v-if="complete && review.remove_url"
                type="button"
                :disabled="busy"
                class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-semibold text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive disabled:opacity-60"
                @click="remove"
            >
                <BookmarkMinus class="size-4" aria-hidden="true" />
                Bỏ khỏi ôn tập
            </button>
            <Link
                :href="review.review_url"
                class="text-sm font-semibold text-primary underline-offset-4 hover:underline"
                >Đi ôn tập</Link
            >
        </template>
        <p v-else class="text-sm text-muted-foreground">
            <Link
                :href="login()"
                class="font-bold text-primary underline-offset-4 hover:underline"
                >Đăng nhập</Link
            >
            để lưu từ vào <b>lịch ôn tập</b> của riêng bạn.
        </p>
        <p v-if="error" role="alert" class="w-full text-sm text-destructive">
            {{ error }}
        </p>
    </div>
</template>
