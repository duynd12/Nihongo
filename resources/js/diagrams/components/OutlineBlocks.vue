<script setup lang="ts">
import { ArrowDown } from '@lucide/vue';
import { computed } from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import type { DiagramNode, OutlineBlock } from '../model';
import { useDiagramContext } from '../context';
import DiagramNodeCard from './DiagramNodeCard.vue';
import DiagramNodeDetail from './DiagramNodeDetail.vue';

/**
 * Renders outline blocks top to bottom. In `inline` mode consecutive elements sit side
 * by side (sentence order) and the chosen one is explained below the row; otherwise each
 * card opens its explanation right under itself.
 */
const props = defineProps<{ blocks: OutlineBlock[]; inline?: boolean }>();

const { selectedId, domId } = useDiagramContext();

type Run =
    | { kind: 'nodes'; nodes: DiagramNode[] }
    | Exclude<OutlineBlock, { kind: 'node' }>;

const runs = computed<Run[]>(() => {
    const result: Run[] = [];

    for (const block of props.blocks) {
        const last = result.at(-1);
        if (block.kind === 'node') {
            if (last?.kind === 'nodes' && props.inline) {
                last.nodes.push(block.node);
            } else {
                result.push({ kind: 'nodes', nodes: [block.node] });
            }
        } else {
            result.push(block);
        }
    }

    return result;
});

const detailId = (id: string) => `${domId}-detail-${id}`;
</script>

<template>
    <div class="space-y-2">
        <template v-for="(run, index) in runs" :key="index">
            <div v-if="run.kind === 'nodes' && inline">
                <ol class="flex flex-wrap gap-2" role="list">
                    <li v-for="node in run.nodes" :key="node.id">
                        <DiagramNodeCard
                            :node="node"
                            compact
                            :controls="detailId(node.id)"
                        />
                    </li>
                </ol>
                <template v-for="node in run.nodes" :key="node.id">
                    <div
                        v-if="selectedId === node.id"
                        :id="detailId(node.id)"
                        class="mt-3 rounded-lg border bg-muted/40 p-4"
                    >
                        <DiagramNodeDetail :node="node" />
                    </div>
                </template>
            </div>

            <template v-else-if="run.kind === 'nodes'">
                <div v-for="node in run.nodes" :key="node.id">
                    <DiagramNodeCard
                        :node="node"
                        :controls="detailId(node.id)"
                    />
                    <div
                        v-if="selectedId === node.id"
                        :id="detailId(node.id)"
                        class="mt-1 rounded-lg border bg-muted/40 p-4"
                    >
                        <DiagramNodeDetail :node="node" />
                    </div>
                </div>
            </template>

            <div
                v-else-if="run.kind === 'arrow'"
                class="flex items-center gap-3 py-1 pl-4"
            >
                <ArrowDown
                    :class="[
                        'size-6 shrink-0',
                        run.emphasis ? 'text-primary' : 'text-muted-foreground',
                    ]"
                    aria-hidden="true"
                />
                <span class="text-sm">
                    <JaText
                        v-if="run.ja"
                        :text="run.ja"
                        class="mr-2 font-medium"
                    />
                    <JaText v-if="run.label" :text="run.label" lang="vi" />
                </span>
            </div>

            <section
                v-else-if="run.kind === 'group'"
                class="space-y-2 rounded-lg border border-dashed p-3"
            >
                <h4 class="text-sm font-semibold">
                    <JaText :text="run.title" lang="vi" />
                </h4>
                <OutlineBlocks :blocks="run.blocks" />
            </section>

            <section v-else-if="run.kind === 'links'" class="pt-2">
                <h4 class="mb-1 text-sm font-semibold">
                    <JaText :text="run.title" lang="vi" />
                </h4>
                <ul class="space-y-1 text-sm">
                    <li
                        v-for="(link, i) in run.links"
                        :key="i"
                        class="flex flex-wrap items-baseline gap-x-2"
                    >
                        <JaText :text="link.from.ja" class="font-medium" />
                        <span aria-hidden="true">→</span>
                        <span class="sr-only">nối tới</span>
                        <JaText :text="link.to.ja" class="font-medium" />
                        <span class="text-muted-foreground">
                            <JaText
                                v-if="link.ja"
                                :text="link.ja"
                                class="mr-1"
                            />{{ link.label }}
                        </span>
                    </li>
                </ul>
            </section>
        </template>
    </div>
</template>
