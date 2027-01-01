<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';

/** How to tell on from kun readings. Open on the list page, folded on each kanji. */
defineProps<{ open?: boolean }>();

const rules = [
    {
        see: 'Nhiều kanji đi liền nhau',
        name: 'Âm on',
        script: 'ghi bằng katakana',
        words: [
            { ja: '{水曜日|すいようび}', vi: 'thứ tư' },
            { ja: '{食堂|しょくどう}', vi: 'nhà ăn' },
        ],
    },
    {
        see: 'Kanji đứng một mình, hoặc có hiragana theo sau',
        name: 'Âm kun',
        script: 'ghi bằng hiragana',
        words: [
            { ja: '{水|みず}', vi: 'nước' },
            { ja: '{食|た}べます', vi: 'ăn' },
        ],
    },
];
</script>

<template>
    <details
        :open="open"
        class="group rounded-2xl border-2 border-primary/15 bg-card shadow-sm"
    >
        <summary
            class="flex cursor-pointer list-none items-center justify-between gap-3 p-5 font-bold [&::-webkit-details-marker]:hidden"
        >
            Khi nào đọc âm on, khi nào đọc âm kun?
            <ChevronDown
                class="size-5 shrink-0 text-primary transition group-open:rotate-180"
                aria-hidden="true"
            />
        </summary>

        <div class="px-5 pb-5">
            <div class="grid gap-4 md:grid-cols-2">
                <section
                    v-for="rule in rules"
                    :key="rule.name"
                    class="flex flex-col rounded-2xl bg-secondary/50 p-5"
                >
                    <p>{{ rule.see }}</p>
                    <p class="mt-1 mb-4">
                        <b class="text-xl text-primary">→ {{ rule.name }}</b>
                        <span class="text-sm text-muted-foreground">
                            ({{ rule.script }})</span
                        >
                    </p>
                    <ul class="mt-auto grid grid-cols-2 gap-3">
                        <li
                            v-for="word in rule.words"
                            :key="word.ja"
                            class="rounded-xl bg-card p-3 text-center"
                        >
                            <JaText
                                :text="word.ja"
                                as="p"
                                class="text-xl leading-loose font-bold"
                                :furigana="true"
                            />
                            <p class="text-sm">{{ word.vi }}</p>
                        </li>
                    </ul>
                </section>
            </div>
            <div
                class="mt-4 rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-4"
            >
                <p class="font-bold">Ngoại lệ hay gặp</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>
                        <b>Số đếm</b> đứng một mình vẫn thường đọc âm on:
                        <JaText text="{二|に}" :furigana="true" /> (số hai). Có
                        <span lang="ja" class="font-ja">つ</span> theo sau thì
                        đọc âm kun:
                        <JaText text="{二|ふた}つ" :furigana="true" /> (hai
                        cái). Riêng 4 (<span lang="ja" class="font-ja"
                            >よん</span
                        >) và 7 (<span lang="ja" class="font-ja">なな</span>) là
                        âm kun.
                    </li>
                    <li>
                        <b>Vài từ một chữ</b> cũng đọc âm on:
                        <JaText text="{本|ほん}" :furigana="true" /> (sách),
                        <JaText text="{駅|えき}" :furigana="true" /> (nhà ga).
                    </li>
                </ul>
            </div>
        </div>
    </details>
</template>
