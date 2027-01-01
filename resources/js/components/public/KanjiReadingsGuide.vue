<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import JaText from '@/components/japanese/JaText.vue';

/** Explains on/kun readings to beginners. Open on the list page, folded on each kanji. */
defineProps<{ open?: boolean }>();

const readings = [
    {
        name: 'Âm on',
        ja: '{音読|おんよ}み',
        origin: 'Cách đọc mượn từ tiếng Trung, nên thường nghe gần giống âm Hán Việt.',
        script: 'Viết bằng katakana',
        when: 'Thường dùng khi chữ ghép với kanji khác',
        reading: 'スイ',
        word: '{水曜日|すいようび}',
        meaning: 'thứ tư',
    },
    {
        name: 'Âm kun',
        ja: '{訓読|くんよ}み',
        origin: 'Từ gốc của người Nhật, được gắn vào chữ Hán có cùng nghĩa.',
        script: 'Viết bằng hiragana',
        when: 'Thường dùng khi chữ đứng một mình hoặc có hiragana theo sau',
        reading: 'みず',
        word: '{水|みず}',
        meaning: 'nước',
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
            <span
                >Âm on và âm kun là gì?
                <span class="text-primary"
                    >Vì sao một chữ có nhiều cách đọc?</span
                >
            </span>
            <ChevronDown
                class="size-5 shrink-0 text-primary transition group-open:rotate-180"
                aria-hidden="true"
            />
        </summary>

        <div class="grid gap-4 px-5 pb-5">
            <p>
                Người Nhật mượn chữ Hán để viết những từ họ đã có sẵn, và mượn
                luôn cả cách đọc của người Trung Quốc. Vì vậy một chữ thường có
                <b>hai kiểu đọc</b>. Ví dụ với chữ
                <b lang="ja" class="font-ja text-primary">水</b> (Thuỷ, nước):
            </p>

            <div class="grid gap-4 md:grid-cols-2">
                <section
                    v-for="item in readings"
                    :key="item.name"
                    class="rounded-2xl bg-secondary/50 p-5"
                >
                    <h3 class="text-lg font-bold text-primary">
                        {{ item.name }}
                        <JaText :text="item.ja" class="ml-1 text-base" />
                    </h3>
                    <p class="mt-2">{{ item.origin }}</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>
                            <b>{{ item.script }}</b>
                        </li>
                        <li>{{ item.when }}</li>
                    </ul>
                    <p
                        class="mt-4 flex flex-wrap items-center gap-3 rounded-xl bg-card p-3"
                    >
                        <b
                            lang="ja"
                            class="rounded-lg bg-primary px-2.5 py-1 font-ja text-primary-foreground"
                            >{{ item.reading }}</b
                        >
                        <JaText
                            :text="item.word"
                            class="text-xl leading-loose font-bold"
                            :furigana="true"
                        />
                        <span>{{ item.meaning }}</span>
                    </p>
                </section>
            </div>

            <div
                class="rounded-xl border-l-4 border-highlight bg-highlight-soft/40 p-4"
            >
                <p class="font-bold">Mẹo học</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>
                        <b>Đoán âm on từ âm Hán Việt:</b> quốc →
                        <span lang="ja" class="font-ja">コク</span>, tam →
                        <span lang="ja" class="font-ja">サン</span>, an →
                        <span lang="ja" class="font-ja">アン</span>. Đây là lợi
                        thế lớn của người Việt.
                    </li>
                    <li>
                        <b>Học cách đọc qua từ</b>, đừng học thuộc từng âm rời.
                        Quy tắc trên có ngoại lệ:
                        <JaText text="{手紙|てがみ}" :furigana="true" /> (thư)
                        là từ ghép nhưng đọc âm kun.
                    </li>
                    <li>
                        Phần trong ngoặc, như
                        <span lang="ja" class="font-ja">い（く）</span>, là đuôi
                        viết bằng hiragana:
                        <JaText text="{行|い}く" :furigana="true" /> (đi).
                    </li>
                </ul>
            </div>
        </div>
    </details>
</template>
