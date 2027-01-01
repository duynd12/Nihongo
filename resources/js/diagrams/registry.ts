import type { Component } from 'vue';
import ComparisonTable from './components/ComparisonTable.vue';
import type {
    DiagramEdge,
    DiagramGraph,
    DiagramNode,
    DiagramOutline,
    NodePlacement,
    OutlineBlock,
} from './model';
import type {
    ActionFlowDefinition,
    ConjugationFlowDefinition,
    ConjugationForm,
    DiagramDefinitions,
    DiagramLink,
    DiagramTerm,
    DiagramType,
    GrammarStructureDefinition,
    SentenceAnalysisDefinition,
    TimelineDefinition,
} from './types';

/**
 * The diagram registry: one entry per diagram type. An entry turns a validated
 * definition into the neutral model (model.ts) and lays it out. Adding a type means
 * adding a schema, a registry entry and fixtures; the host and views stay unchanged.
 *
 * Entries only re-arrange what the editor wrote. They never derive grammar from the
 * shape of the data (no guessing roles, particles or meanings).
 */
export type RegistryEntry<T extends DiagramType> = {
    /** Builds the node-edge graph, or null for types shown only as a table. */
    graph: ((definition: DiagramDefinitions[T]) => DiagramGraph) | null;
    /** Builds the vertical list used on small screens, without JS and for SSR. */
    outline: ((definition: DiagramDefinitions[T]) => DiagramOutline) | null;
    /** A dedicated view replacing graph and outline (e.g. a comparison table). */
    view?: Component;
};

/** Grid used by the computed layouts (node cards are 208px wide). */
const COLUMN = 280;
const ROW = 190;
/** Rows that only run sideways need no room for links between them. */
const FORM_ROW = 150;
/** One-row layouts use compact 176px cards; their links run underneath. */
const ROW_COLUMN = 200;
/** Wider gap where edges carry a label between two nodes on one row. */
const LABELLED_COLUMN = 380;
/** Three cards fit the article column at the smallest zoom only with a narrower gap. */
const labelledColumn = (cards: number) => (cards > 2 ? 346 : LABELLED_COLUMN);

function termNode(term: DiagramTerm, badge?: string): DiagramNode {
    return {
        id: term.id,
        ja: term.ja,
        romaji: term.romaji,
        vi: term.vi,
        role: term.role,
        particle: term.particle,
        explanation: term.explanation_vi,
        example: term.example,
        optional: term.optional,
        badge,
    };
}

function formNode(form: ConjugationForm): DiagramNode {
    return {
        id: form.id,
        ja: form.ja,
        romaji: form.romaji,
        vi: form.label_vi,
        explanation: form.explanation_vi,
    };
}

function linkEdges(links: DiagramLink[] | undefined): DiagramEdge[] {
    return (links ?? []).map((link, i) => ({
        id: `link-${i}`,
        source: link.from,
        target: link.to,
        label: link.label_vi,
        ja: link.ja,
        kind: 'link',
    }));
}

/**
 * Links under a row: each label sits below the word at the end that differs between the
 * links. In the middle of the curves, labels would cover one another.
 */
function rowEdges(links: DiagramLink[] | undefined): DiagramEdge[] {
    const edges = linkEdges(links);
    const sharedTarget =
        new Set(edges.map((edge) => edge.target)).size < edges.length;

    return edges.map((edge) => ({
        ...edge,
        labelEnd: sharedTarget ? 'source' : 'target',
    }));
}

/** Nodes in one row, in sentence order; links curve underneath. */
function rowPlacement(nodes: { id: string }[]): Record<string, NodePlacement> {
    return Object.fromEntries(
        nodes.map((node, i) => [
            node.id,
            { x: i * ROW_COLUMN, y: 0, source: 'bottom', target: 'bottom' },
        ]),
    );
}

function linkList(
    title: string,
    links: DiagramLink[] | undefined,
    nodes: DiagramNode[],
): OutlineBlock[] {
    const byId = new Map(nodes.map((node) => [node.id, node]));
    const resolved = (links ?? []).flatMap((link) => {
        const from = byId.get(link.from);
        const to = byId.get(link.to);

        return from && to
            ? [{ from, to, label: link.label_vi, ja: link.ja }]
            : [];
    });

    return resolved.length > 0
        ? [{ kind: 'links', title, links: resolved }]
        : [];
}

const actionFlow: RegistryEntry<'action_flow'> = {
    graph(d: ActionFlowDefinition) {
        const subject = 'Chủ ngữ của câu';
        const nodes = [
            termNode(d.actor, d.subject === 'actor' ? subject : undefined),
            termNode(
                d.receiver,
                d.subject === 'receiver' ? subject : undefined,
            ),
            termNode(d.action),
            ...(d.object ? [termNode(d.object)] : []),
        ];
        const edges: DiagramEdge[] = [
            {
                id: 'benefit',
                source: d.actor.id,
                target: d.receiver.id,
                label: d.benefit.label_vi,
                ja: d.benefit.ja,
                kind: 'benefit',
            },
            {
                id: 'performs',
                source: d.actor.id,
                target: d.action.id,
                label: 'thực hiện',
                kind: 'link',
                sourceSide: 'right',
            },
            ...(d.object
                ? [
                      {
                          id: 'object',
                          source: d.action.id,
                          target: d.object.id,
                          label: 'tác động lên',
                          kind: 'link',
                      } as DiagramEdge,
                  ]
                : []),
        ];
        const placement: Record<string, NodePlacement> = {
            [d.actor.id]: { x: 0, y: 0, source: 'bottom', target: 'top' },
            [d.receiver.id]: {
                x: 0,
                y: ROW * 1.6,
                source: 'bottom',
                target: 'top',
            },
            [d.action.id]: {
                x: COLUMN * 1.15,
                y: ROW * 0.8,
                source: 'right',
                target: 'left',
            },
        };
        if (d.object) {
            placement[d.object.id] = {
                x: COLUMN * 2.25,
                y: ROW * 0.8,
                source: 'right',
                target: 'left',
            };
        }

        return { nodes, edges, placement };
    },
    outline(d: ActionFlowDefinition) {
        const graph = actionFlow.graph!(d);
        const [actor, receiver, action, object] = graph.nodes;

        return {
            sentence: d.sentence,
            blocks: [
                { kind: 'node', node: actor },
                {
                    kind: 'arrow',
                    label: d.benefit.label_vi,
                    ja: d.benefit.ja,
                    emphasis: true,
                },
                { kind: 'node', node: receiver },
                {
                    kind: 'group',
                    title: 'Hành động',
                    blocks: [
                        { kind: 'node', node: action },
                        ...(object
                            ? [{ kind: 'node', node: object } as OutlineBlock]
                            : []),
                    ],
                },
            ],
            notes: [d.perspective_vi, ...(d.notes_vi ?? [])],
        };
    },
};

const grammarStructure: RegistryEntry<'grammar_structure'> = {
    graph(d: GrammarStructureDefinition) {
        return {
            nodes: d.slots.map((slot) => termNode(slot)),
            edges: rowEdges(d.links),
            placement: rowPlacement(d.slots),
            compact: true,
        };
    },
    outline(d: GrammarStructureDefinition) {
        const nodes = d.slots.map((slot) => termNode(slot));

        return {
            inline: true,
            blocks: [
                ...nodes.map((node): OutlineBlock => ({ kind: 'node', node })),
                ...linkList('Quan hệ giữa các thành phần', d.links, nodes),
            ],
            notes: d.notes_vi ?? [],
        };
    },
};

const sentenceAnalysis: RegistryEntry<'sentence_analysis'> = {
    graph(d: SentenceAnalysisDefinition) {
        return {
            nodes: d.tokens.map((token) => termNode(token)),
            edges: rowEdges(d.relations),
            placement: rowPlacement(d.tokens),
            compact: true,
        };
    },
    outline(d: SentenceAnalysisDefinition) {
        const nodes = d.tokens.map((token) => termNode(token));

        return {
            sentence: d.sentence,
            inline: true,
            blocks: [
                ...nodes.map((node): OutlineBlock => ({ kind: 'node', node })),
                ...linkList('Quan hệ trong câu', d.relations, nodes),
            ],
            notes: d.notes_vi ?? [],
        };
    },
};

/** Explicit connectors, or plain "then" arrows between consecutive events. */
function timelineEdges(d: TimelineDefinition): DiagramEdge[] {
    if (d.connectors && d.connectors.length > 0) {
        return d.connectors.map((c, i) => ({
            id: `seq-${i}`,
            source: c.from,
            target: c.to,
            label: c.label_vi,
            ja: c.ja,
            kind: 'sequence',
        }));
    }

    return d.events.slice(1).map((event, i) => ({
        id: `seq-${i}`,
        source: d.events[i].id,
        target: event.id,
        kind: 'sequence',
    }));
}

const timeline: RegistryEntry<'timeline'> = {
    graph(d: TimelineDefinition) {
        const placement = Object.fromEntries(
            d.events.map((event, i): [string, NodePlacement] => [
                event.id,
                {
                    x: i * labelledColumn(d.events.length),
                    y: 0,
                    source: 'right',
                    target: 'left',
                },
            ]),
        );

        return {
            nodes: d.events.map((event, i) => termNode(event, `Bước ${i + 1}`)),
            edges: timelineEdges(d),
            placement,
        };
    },
    outline(d: TimelineDefinition) {
        const edges = timelineEdges(d);
        const blocks: OutlineBlock[] = [];

        d.events.forEach((event, i) => {
            if (i > 0) {
                const edge = edges.find(
                    (e) =>
                        e.target === event.id &&
                        e.source === d.events[i - 1].id,
                );
                blocks.push({
                    kind: 'arrow',
                    label: edge?.label ?? 'sau đó',
                    ja: edge?.ja,
                });
            }
            blocks.push({
                kind: 'node',
                node: termNode(event, `Bước ${i + 1}`),
            });
        });

        return { sentence: d.sentence, blocks, notes: d.notes_vi ?? [] };
    },
};

const conjugationFlow: RegistryEntry<'conjugation_flow'> = {
    graph(d: ConjugationFlowDefinition) {
        const nodes: DiagramNode[] = [];
        const edges: DiagramEdge[] = [];
        const placement: Record<string, NodePlacement> = {};

        const columnWidth = labelledColumn(
            1 + Math.max(...d.paths.map((path) => path.steps.length)),
        );

        d.paths.forEach((path, row) => {
            const forms = [path.base, ...path.steps.map((step) => step.result)];
            forms.forEach((form, column) => {
                // The list view shows the group name as a heading; here it sits on the first card.
                nodes.push(
                    column === 0
                        ? { ...formNode(form), badge: path.label_vi }
                        : formNode(form),
                );
                placement[form.id] = {
                    x: column * columnWidth,
                    y: row * FORM_ROW,
                    source: 'right',
                    target: 'left',
                };
            });
            path.steps.forEach((step, i) => {
                edges.push({
                    id: `${path.id}-${i}`,
                    source: forms[i].id,
                    target: step.result.id,
                    label: step.rule_vi,
                    kind: 'step',
                });
            });
        });

        return { nodes, edges, placement };
    },
    outline(d: ConjugationFlowDefinition) {
        return {
            blocks: d.paths.map((path): OutlineBlock => ({
                kind: 'group',
                title: path.label_vi,
                blocks: [
                    { kind: 'node', node: formNode(path.base) },
                    ...path.steps.flatMap((step): OutlineBlock[] => [
                        { kind: 'arrow', label: step.rule_vi },
                        { kind: 'node', node: formNode(step.result) },
                    ]),
                ],
            })),
            notes: d.notes_vi ?? [],
        };
    },
};

const comparison: RegistryEntry<'comparison'> = {
    graph: null,
    outline: null,
    view: ComparisonTable,
};

export const diagramRegistry: { [T in DiagramType]: RegistryEntry<T> } = {
    action_flow: actionFlow,
    grammar_structure: grammarStructure,
    conjugation_flow: conjugationFlow,
    comparison,
    sentence_analysis: sentenceAnalysis,
    timeline,
};
