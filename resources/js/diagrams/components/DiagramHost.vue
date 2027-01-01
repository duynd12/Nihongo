<script setup lang="ts">
import { List, Network, RotateCcw } from '@lucide/vue';
import {
    computed,
    defineAsyncComponent,
    onBeforeUnmount,
    onMounted,
    provide,
    ref,
    useId,
} from 'vue';
import JaText from '@/components/japanese/JaText.vue';
import { furiganaPlainText } from '@/lib/furigana';
import { Button } from '@/components/ui/button';
import type { DiagramContext } from '../context';
import { diagramContextKey } from '../context';
import { neighbours } from '../model';
import type { DiagramGraph, DiagramOutline } from '../model';
import { diagramRegistry } from '../registry';
import type { DiagramPayload, DiagramType } from '../types';
import { validateDiagram } from '../validate';
import OutlineBlocks from './OutlineBlocks.vue';
import DiagramNodeDetail from './DiagramNodeDetail.vue';

/**
 * Renders any diagram type. The definition is validated first; an invalid diagram is
 * not drawn (a short notice is shown instead), so a bad edit can never show learners a
 * wrong picture.
 *
 * Views:
 * - list: vertical outline. Rendered on the server (SEO, no-JS, screen readers) and
 *   used on narrow screens, where a node graph would be too small to read.
 * - graph: Vue Flow, loaded in the browser on screens ≥ 768px; the learner can switch.
 * - a type's own view (the comparison table) replaces both.
 */
const props = withDefaults(
    defineProps<{
        diagram: DiagramPayload;
        roleLabels?: Record<string, string>;
        grammarUrls?: Record<string, string>;
    }>(),
    { roleLabels: () => ({}), grammarUrls: () => ({}) },
);

const DiagramFlow = defineAsyncComponent(() => import('./DiagramFlow.vue'));

const errors = computed(() =>
    validateDiagram(props.diagram.type, props.diagram.definition),
);
const valid = computed(() => errors.value.length === 0);

const entry = computed(() =>
    valid.value ? diagramRegistry[props.diagram.type as DiagramType] : null,
);

// The registry entry and the definition always share a type once validated.
/* eslint-disable @typescript-eslint/no-explicit-any */
const graph = computed<DiagramGraph | null>(
    () => (entry.value?.graph as any)?.(props.diagram.definition) ?? null,
);
const outline = computed<DiagramOutline | null>(
    () => (entry.value?.outline as any)?.(props.diagram.definition) ?? null,
);
/* eslint-enable @typescript-eslint/no-explicit-any */

const selectedId = ref<string | null>(null);
const relatedIds = computed(() =>
    selectedId.value === null || graph.value === null
        ? new Set<string>()
        : neighbours(graph.value.edges, selectedId.value),
);
/** Graph height from its layout: tall enough for every row, never a fixed empty box. */
const graphHeight = computed(() => {
    const ys = Object.values(graph.value?.placement ?? {}).map((p) => p.y);
    const span = ys.length > 0 ? Math.max(...ys) - Math.min(...ys) : 0;

    return `${Math.min(Math.max(span + 200, 260), 960)}px`;
});

const selectedNode = computed(
    () =>
        graph.value?.nodes.find((node) => node.id === selectedId.value) ?? null,
);

const domId = `diagram-${useId()}`;

provide<DiagramContext>(diagramContextKey, {
    roleLabels: props.roleLabels,
    selectedId,
    relatedIds,
    select: (id) => (selectedId.value = id),
    domId,
});

// The graph view needs the browser and room; start every render as a list.
const mode = ref<'list' | 'graph'>('list');
const wideScreen = ref(false);
const resetToken = ref(0);
let media: MediaQueryList | null = null;

const onMediaChange = () => {
    wideScreen.value = media?.matches ?? false;
    mode.value = wideScreen.value && graph.value !== null ? 'graph' : 'list';
};

onMounted(() => {
    if (valid.value === false && import.meta.env.DEV) {
        console.warn(
            `Diagram ${props.diagram.id} is invalid and was not rendered.`,
            errors.value,
        );
    }
    // Without matchMedia (very old browsers, tests) the list view simply stays.
    if (typeof window.matchMedia !== 'function') {
        return;
    }
    media = window.matchMedia('(min-width: 768px)');
    media.addEventListener('change', onMediaChange);
    onMediaChange();
});

onBeforeUnmount(() => media?.removeEventListener('change', onMediaChange));

function reset(): void {
    selectedId.value = null;
    resetToken.value++;
}
</script>

<template>
    <figure
        class="space-y-3 rounded-xl border bg-card p-4 sm:p-5"
        :aria-labelledby="`${domId}-title`"
        :data-diagram-type="diagram.type"
    >
        <div class="flex flex-wrap items-start justify-between gap-3">
            <figcaption class="space-y-0.5">
                <p class="text-sm text-muted-foreground">
                    {{ diagram.type_label }}
                </p>
                <JaText
                    :id="`${domId}-title`"
                    :text="diagram.title_vi"
                    as="h3"
                    lang="vi"
                    class="text-base font-semibold"
                />
                <JaText
                    v-if="diagram.caption_vi"
                    :text="diagram.caption_vi"
                    as="p"
                    lang="vi"
                    class="text-sm text-muted-foreground"
                />
            </figcaption>
            <div
                v-if="valid && wideScreen && graph"
                class="flex flex-wrap items-center gap-2"
            >
                <div
                    class="inline-flex rounded-md border p-0.5"
                    role="group"
                    aria-label="Cách hiển thị"
                >
                    <Button
                        size="sm"
                        :variant="mode === 'graph' ? 'secondary' : 'ghost'"
                        :aria-pressed="mode === 'graph'"
                        @click="mode = 'graph'"
                    >
                        <Network aria-hidden="true" /> Sơ đồ
                    </Button>
                    <Button
                        size="sm"
                        :variant="mode === 'list' ? 'secondary' : 'ghost'"
                        :aria-pressed="mode === 'list'"
                        @click="mode = 'list'"
                    >
                        <List aria-hidden="true" /> Danh sách
                    </Button>
                </div>
                <Button
                    v-if="mode === 'graph'"
                    size="sm"
                    variant="outline"
                    @click="reset"
                >
                    <RotateCcw aria-hidden="true" /> Đặt lại
                </Button>
            </div>
        </div>

        <p
            v-if="!valid"
            class="rounded-lg bg-muted p-3 text-sm text-muted-foreground"
        >
            Sơ đồ này đang được cập nhật.
        </p>

        <component
            :is="entry.view"
            v-else-if="entry?.view"
            :definition="diagram.definition"
            :grammar-urls="grammarUrls"
        />

        <template v-else-if="entry">
            <div v-if="outline?.sentence" class="rounded-lg bg-muted/50 p-3">
                <JaText
                    :text="outline.sentence.ja"
                    as="p"
                    class="text-lg leading-[1.9]"
                />
                <p
                    v-if="outline.sentence.romaji"
                    class="text-sm text-muted-foreground italic"
                >
                    {{ outline.sentence.romaji }}
                </p>
                <JaText :text="outline.sentence.vi" as="p" lang="vi" />
            </div>

            <div v-if="mode === 'graph' && graph" class="space-y-3">
                <div
                    class="overflow-hidden rounded-lg bg-background"
                    :style="{ height: graphHeight }"
                >
                    <DiagramFlow
                        :graph="graph"
                        :reset-token="resetToken"
                        :label="furiganaPlainText(diagram.title_vi)"
                    />
                </div>
                <aside
                    :class="selectedNode && 'rounded-lg border bg-muted/30 p-4'"
                    aria-live="polite"
                >
                    <DiagramNodeDetail
                        v-if="selectedNode"
                        :node="selectedNode"
                    />
                    <p v-else class="text-sm text-muted-foreground">
                        Bấm vào một ô trong sơ đồ để xem nghĩa, vai trò và ví
                        dụ.
                    </p>
                </aside>
            </div>

            <OutlineBlocks
                v-else-if="outline"
                :blocks="outline.blocks"
                :inline="outline.inline"
            />

            <ul
                v-if="outline?.notes.length"
                class="list-disc space-y-1 pl-5 text-sm text-muted-foreground"
            >
                <li v-for="(note, i) in outline.notes" :key="i">
                    <JaText :text="note" lang="vi" />
                </li>
            </ul>
        </template>
    </figure>
</template>
