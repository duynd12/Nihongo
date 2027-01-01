<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BookmarkMinus, CalendarCheck, Eye, PartyPopper } from '@lucide/vue';
import { onBeforeUnmount, onMounted } from 'vue';
import SeoHead from '@/components/public/SeoHead.vue';
import RatingBar from '@/components/srs/RatingBar.vue';
import ReviewCardView from '@/components/srs/ReviewCardView.vue';
import { useReviewSession } from '@/composables/useReviewSession';
import { index as vocabularyIndex } from '@/routes/vocabulary';
import { postJson } from '@/lib/http';
import { grade, removeWord } from '@/routes/review';
import type { Seo } from '@/types/content';
import type { RatingValue, ReviewSession } from '@/types/srs';

const props = defineProps<
    ReviewSession & {
        deck: { words: number; mastered: number };
        seo: Seo;
    }
>();

const {
    card,
    counts,
    revealed,
    busy,
    notice,
    error,
    reviewedToday,
    done,
    reveal,
    rate,
    show,
} = useReviewSession(
    { card: props.card, counts: props.counts },
    (id) => grade(id).url,
);

// Takes the current word (both directions) out of review; its history is kept.
async function removeCurrent() {
    if (!card.value || busy.value) {
        return;
    }

    busy.value = true;
    error.value = null;
    try {
        show(
            await postJson<ReviewSession>(
                removeWord(card.value.word.slug).url,
                {},
                'DELETE',
            ),
        );
        notice.value = 'Đã bỏ từ này khỏi ôn tập.';
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        busy.value = false;
    }
}

const keys: Record<string, RatingValue> = {
    '1': 'again',
    '2': 'hard',
    '3': 'good',
    '4': 'easy',
};

// Space/Enter shows the answer; 1–4 answer. Ignored while typing in a field.
function onKey(event: KeyboardEvent) {
    const target = event.target;
    const typing =
        target instanceof Element &&
        target.closest('input, textarea, select, [contenteditable]') !== null;
    if (typing || event.repeat) {
        return;
    }

    if (!revealed.value && (event.key === ' ' || event.key === 'Enter')) {
        event.preventDefault();
        reveal();
    } else if (revealed.value && keys[event.key]) {
        rate(keys[event.key]);
    }
}

onMounted(() => window.addEventListener('keydown', onKey));
onBeforeUnmount(() => window.removeEventListener('keydown', onKey));
</script>

<template>
    <SeoHead :seo="seo" />

    <div class="mx-auto max-w-2xl">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">Ôn tập từ vựng</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Có <b class="text-foreground">{{ deck.words }}</b> từ trong
                    lịch ôn, <b class="text-success">{{ deck.mastered }}</b> từ
                    đã thuộc.
                </p>
            </div>
            <dl
                class="flex gap-2 text-center text-xs font-semibold"
                aria-label="Thẻ còn lại hôm nay"
            >
                <div class="rounded-xl bg-primary/10 px-3 py-2 text-primary">
                    <dt>Mới</dt>
                    <dd class="text-lg font-bold">{{ counts.new }}</dd>
                </div>
                <div
                    class="rounded-xl bg-destructive/10 px-3 py-2 text-destructive"
                >
                    <dt>Đang học</dt>
                    <dd class="text-lg font-bold">{{ counts.learning }}</dd>
                </div>
                <div class="rounded-xl bg-success/10 px-3 py-2 text-success">
                    <dt>Cần ôn</dt>
                    <dd class="text-lg font-bold">{{ counts.review }}</dd>
                </div>
            </dl>
        </header>

        <p
            v-if="notice"
            role="status"
            class="mt-4 rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-3 text-sm"
        >
            {{ notice }}
        </p>
        <p
            v-if="error"
            role="alert"
            class="mt-4 rounded-xl border-l-4 border-destructive bg-destructive/10 p-3 text-sm font-semibold text-destructive"
        >
            {{ error }}
        </p>

        <template v-if="card">
            <ReviewCardView :card="card" :revealed="revealed" class="mt-6" />

            <div class="mt-5">
                <button
                    v-if="!revealed"
                    type="button"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-primary px-4 py-4 text-lg font-bold text-primary-foreground shadow-sm transition hover:bg-primary/90"
                    @click="reveal"
                >
                    <Eye class="size-5" aria-hidden="true" />
                    Xem đáp án
                </button>
                <template v-else>
                    <p class="mb-2 text-center text-sm font-semibold">
                        Bạn <b>nhớ từ này</b> đến đâu?
                    </p>
                    <RatingBar
                        :ratings="card.ratings"
                        :disabled="busy"
                        @rate="rate"
                    />
                </template>
                <p
                    class="mt-3 hidden text-center text-xs text-muted-foreground sm:block"
                >
                    Phím tắt: <kbd>Space</kbd> xem đáp án, <kbd>1</kbd>–<kbd
                        >4</kbd
                    >
                    để chọn.
                </p>
                <button
                    type="button"
                    :disabled="busy"
                    class="mx-auto mt-3 flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-muted-foreground transition hover:bg-destructive/10 hover:text-destructive disabled:opacity-60"
                    @click="removeCurrent"
                >
                    <BookmarkMinus class="size-3.5" aria-hidden="true" />
                    Bỏ từ này khỏi ôn tập
                </button>
            </div>
        </template>

        <section
            v-else-if="done"
            class="mt-8 rounded-3xl border-2 border-success/30 bg-success/5 px-6 py-10 text-center"
        >
            <PartyPopper
                v-if="reviewedToday > 0"
                class="mx-auto size-10 text-success"
                aria-hidden="true"
            />
            <CalendarCheck
                v-else
                class="mx-auto size-10 text-success"
                aria-hidden="true"
            />
            <h2 class="mt-3 text-2xl font-bold">
                {{
                    reviewedToday > 0
                        ? `Xong! Bạn vừa ôn ${reviewedToday} thẻ.`
                        : deck.words > 0
                          ? 'Hôm nay không còn thẻ nào cần ôn.'
                          : 'Bạn chưa thêm từ nào để ôn.'
                }}
            </h2>
            <p class="mt-2 text-muted-foreground">
                <template v-if="deck.words > 0"
                    >Hãy quay lại vào <b>ngày mai</b>: lịch ôn sẽ tự nhắc những
                    từ bạn sắp quên.</template
                >
                <template v-else
                    >Mở một bài học hoặc một từ, rồi bấm
                    <b>Thêm vào ôn tập</b>.</template
                >
            </p>
            <Link
                :href="vocabularyIndex()"
                class="mt-5 inline-block rounded-xl bg-primary px-4 py-2 font-bold text-primary-foreground hover:bg-primary/90"
                >Xem danh sách từ vựng</Link
            >
        </section>
    </div>
</template>
