import { describe, expect, it } from 'vite-plus/test';
import cases from '../../../../tests/fixtures/diagrams/cases.json';
import { diagramRegistry } from '../registry';
import type { DiagramGraph, DiagramOutline, OutlineBlock } from '../model';
import type {
    ActionFlowDefinition,
    DiagramType,
    TimelineDefinition,
} from '../types';

type Case = {
    name: string;
    type: DiagramType;
    errors: string[];
    definition: never;
};

const valid = (cases as Case[]).filter((c) => c.errors.length === 0);
const build = (c: Case) => {
    const entry = diagramRegistry[c.type];

    return {
        graph:
            (entry.graph as ((d: never) => DiagramGraph) | null)?.(
                c.definition,
            ) ?? null,
        outline:
            (entry.outline as ((d: never) => DiagramOutline) | null)?.(
                c.definition,
            ) ?? null,
        view: entry.view,
    };
};

function outlineNodeIds(blocks: OutlineBlock[]): string[] {
    return blocks.flatMap((block) => {
        if (block.kind === 'node') {
            return [block.node.id];
        }

        return block.kind === 'group' ? outlineNodeIds(block.blocks) : [];
    });
}

describe('diagram registry', () => {
    it('has an entry for every diagram type, with a graph, an outline or its own view', () => {
        for (const entry of Object.values(diagramRegistry)) {
            expect(
                entry.view !== undefined ||
                    (entry.graph !== null && entry.outline !== null),
            ).toBe(true);
        }
    });

    it.each(valid.map((c) => [c.name, c] as const))(
        'lays out every element of: %s',
        (_name, c) => {
            const { graph, outline, view } = build(c);
            if (view) {
                return;
            }

            const ids = new Set(graph!.nodes.map((n) => n.id));
            expect(ids.size).toBe(graph!.nodes.length);
            for (const node of graph!.nodes) {
                expect(graph!.placement[node.id]).toBeDefined();
            }
            for (const edge of graph!.edges) {
                expect(ids.has(edge.source) && ids.has(edge.target)).toBe(true);
            }
            // The list view shows the same elements as the graph, nothing more or less.
            expect(new Set(outlineNodeIds(outline!.blocks))).toEqual(ids);
        },
    );

    it('marks the grammatical subject of an action flow, as the editor set it', () => {
        const base = (cases as Case[]).find(
            (c) => c.name === 'action flow: valid',
        )!;
        const definition = base.definition as ActionFlowDefinition;
        const subject = (d: ActionFlowDefinition) =>
            diagramRegistry.action_flow.graph!(d)
                .nodes.filter((n) => n.badge === 'Chủ ngữ của câu')
                .map((n) => n.id);

        expect(subject(definition)).toEqual([definition.actor.id]);
        expect(subject({ ...definition, subject: 'receiver' })).toEqual([
            definition.receiver.id,
        ]);
    });

    it('draws the benefit arrow from actor to receiver', () => {
        const base = (cases as Case[]).find(
            (c) => c.name === 'action flow: valid',
        )!;
        const definition = base.definition as ActionFlowDefinition;
        const benefit = diagramRegistry.action_flow.graph!(
            definition,
        ).edges.find((e) => e.kind === 'benefit');

        expect([benefit?.source, benefit?.target]).toEqual([
            definition.actor.id,
            definition.receiver.id,
        ]);
    });

    it('links timeline events in order when no connectors are given', () => {
        const base = (cases as Case[]).find(
            (c) => c.name === 'timeline: valid',
        )!;
        const definition = {
            ...(base.definition as TimelineDefinition),
            connectors: [],
        };
        const edges = diagramRegistry.timeline.graph!(definition).edges;

        expect(edges.map((e) => [e.source, e.target])).toEqual([
            ['eat', 'sleep'],
        ]);
    });
});

describe('conjugation flow', () => {
    it('names each group on its first card only', () => {
        const form = (id: string, label_vi: string) => ({
            id,
            ja: 'かきます',
            romaji: 'kakimasu',
            label_vi,
        });
        const graph = diagramRegistry.conjugation_flow.graph!({
            paths: [
                {
                    id: 'g1',
                    label_vi: 'Nhóm I',
                    base: form('a', 'thể ます'),
                    steps: [
                        { rule_vi: 'đổi đuôi', result: form('b', 'thể て') },
                    ],
                },
            ],
        });

        expect(graph.nodes.map((node) => node.badge)).toEqual([
            'Nhóm I',
            undefined,
        ]);
    });
});
