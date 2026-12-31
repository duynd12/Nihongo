<script setup lang="ts">
import JaText from '@/components/japanese/JaText.vue';
import type { DiagramNode } from '../model';
import { useDiagramContext } from '../context';

/** What a learner sees after choosing an element: meaning, role, particle, why, example. */
defineProps<{ node: DiagramNode }>();

const { roleLabels } = useDiagramContext();
</script>

<template>
    <div class="space-y-3 text-sm">
        <div>
            <JaText :text="node.ja" as="p" class="text-xl leading-loose" />
            <p v-if="node.romaji" class="text-muted-foreground italic">
                {{ node.romaji }}
            </p>
        </div>
        <dl class="space-y-2">
            <div>
                <dt class="font-medium text-muted-foreground">Nghĩa</dt>
                <JaText :text="node.vi" as="dd" lang="vi" />
            </div>
            <div v-if="node.role">
                <dt class="font-medium text-muted-foreground">
                    Vai trò ngữ pháp
                </dt>
                <dd>{{ roleLabels[node.role] ?? node.role }}</dd>
            </div>
            <div v-if="node.particle">
                <dt class="font-medium text-muted-foreground">Trợ từ đi kèm</dt>
                <dd><JaText :text="node.particle" class="text-base" /></dd>
            </div>
            <div v-if="node.explanation">
                <dt class="font-medium text-muted-foreground">Giải thích</dt>
                <JaText :text="node.explanation" as="dd" lang="vi" />
            </div>
            <div v-if="node.optional">
                <dt class="font-medium text-muted-foreground">Lưu ý</dt>
                <dd>Thành phần này có thể được lược bỏ khi đã rõ nghĩa.</dd>
            </div>
            <div v-if="node.example">
                <dt class="font-medium text-muted-foreground">Ví dụ</dt>
                <dd class="space-y-0.5">
                    <JaText
                        :text="node.example.ja"
                        as="p"
                        class="text-base leading-loose"
                    />
                    <p
                        v-if="node.example.romaji"
                        class="text-muted-foreground italic"
                    >
                        {{ node.example.romaji }}
                    </p>
                    <JaText :text="node.example.vi" as="p" lang="vi" />
                </dd>
            </div>
        </dl>
    </div>
</template>
