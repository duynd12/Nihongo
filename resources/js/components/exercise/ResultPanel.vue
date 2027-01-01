<script setup lang="ts">
import { CircleCheck, CircleX } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';
import type { GradeResult } from '@/types/content';

defineProps<{ result: GradeResult; japanese: boolean }>();
</script>

<template>
    <div
        role="status"
        class="rounded-xl border-l-4 p-4"
        :class="
            result.correct
                ? 'border-success bg-success/10'
                : 'border-destructive bg-destructive/10'
        "
    >
        <p
            class="flex items-center gap-2 text-lg font-bold"
            :class="result.correct ? 'text-success' : 'text-destructive'"
        >
            <CircleCheck
                v-if="result.correct"
                class="size-5"
                aria-hidden="true"
            />
            <CircleX v-else class="size-5" aria-hidden="true" />
            {{ result.correct ? 'Chính xác!' : 'Chưa đúng' }}
        </p>

        <template v-if="!result.correct && result.answer">
            <p v-if="result.answer.mode === 'text'" class="mt-2">
                <b>Đáp án đúng:</b>
                <template v-for="(text, i) in result.answer.accepted" :key="i">
                    <span v-if="i > 0" class="text-muted-foreground">
                        hoặc
                    </span>
                    <JaText v-if="japanese" :text="text" class="font-bold" />
                    <b v-else>{{ text }}</b>
                </template>
            </p>
            <p v-else-if="result.answer.mode === 'order'" class="mt-2">
                <b>Câu đúng:</b>
                <JaText
                    :text="result.answer.sentence"
                    class="text-lg font-bold"
                />
            </p>
        </template>
        <p
            v-if="
                result.answer?.mode === 'order' &&
                result.answer.also_accept.length > 0
            "
            class="mt-1 text-sm text-muted-foreground"
        >
            Cũng đúng:
            <JaText
                v-for="(alt, i) in result.answer.also_accept"
                :key="i"
                :text="alt"
                class="mr-2"
            />
        </p>

        <p class="mt-2 whitespace-pre-line">
            <b>Giải thích:</b>{{ ' '
            }}<JaText :text="result.explanation_vi" lang="vi" />
        </p>
    </div>
</template>
