import type { ComponentRole } from '@/types/content';

/**
 * Diagram definitions as stored in grammar_diagrams.definition. These mirror the JSON
 * Schemas in resources/diagram-schemas; validate.ts checks data against those schemas
 * before anything is rendered, so these types hold for validated data only.
 */

export type DiagramType =
    | 'action_flow'
    | 'grammar_structure'
    | 'conjugation_flow'
    | 'comparison'
    | 'sentence_analysis'
    | 'timeline';

export type DiagramExample = { ja: string; romaji?: string; vi: string };

export type DiagramTerm = {
    id: string;
    ja: string;
    romaji?: string;
    vi: string;
    role: ComponentRole;
    particle?: string;
    explanation_vi: string;
    example?: DiagramExample;
    optional?: boolean;
};

export type DiagramLink = {
    from: string;
    to: string;
    label_vi: string;
    ja?: string;
};

export type ActionFlowDefinition = {
    sentence: DiagramExample;
    actor: DiagramTerm;
    receiver: DiagramTerm;
    action: DiagramTerm;
    object?: DiagramTerm;
    benefit: { label_vi: string; ja?: string };
    /** Grammatical subject of the sentence; the viewpoint is in perspective_vi. */
    subject: 'actor' | 'receiver';
    perspective_vi: string;
    notes_vi?: string[];
};

export type GrammarStructureDefinition = {
    slots: DiagramTerm[];
    links?: DiagramLink[];
    notes_vi?: string[];
};

export type ConjugationForm = {
    id: string;
    ja: string;
    romaji?: string;
    label_vi: string;
    explanation_vi?: string;
};

export type ConjugationFlowDefinition = {
    paths: {
        id: string;
        label_vi: string;
        base: ConjugationForm;
        steps: { rule_vi: string; result: ConjugationForm }[];
    }[];
    notes_vi?: string[];
};

export type ComparisonDefinition = {
    items: {
        id: string;
        label_ja: string;
        label_vi: string;
        grammar_slug?: string;
    }[];
    dimensions: {
        id: string;
        label_vi: string;
        values: Record<string, string>;
    }[];
    examples?: { item: string; ja: string; romaji?: string; vi: string }[];
    notes_vi?: string[];
};

export type SentenceAnalysisDefinition = {
    sentence: DiagramExample;
    tokens: DiagramTerm[];
    relations?: DiagramLink[];
    notes_vi?: string[];
};

export type TimelineDefinition = {
    sentence: DiagramExample;
    events: DiagramTerm[];
    connectors?: DiagramLink[];
    notes_vi?: string[];
};

export type DiagramDefinitions = {
    action_flow: ActionFlowDefinition;
    grammar_structure: GrammarStructureDefinition;
    conjugation_flow: ConjugationFlowDefinition;
    comparison: ComparisonDefinition;
    sentence_analysis: SentenceAnalysisDefinition;
    timeline: TimelineDefinition;
};

/** A diagram as sent by the server (GrammarDiagramResource). */
export type DiagramPayload<T extends DiagramType = DiagramType> = {
    id: number;
    type: T;
    type_label: string;
    title_vi: string;
    caption_vi: string | null;
    definition: DiagramDefinitions[T];
};

/** A diagram whose definition passed validation, narrowed by type. */
export type ValidDiagram = {
    [T in DiagramType]: DiagramPayload<T>;
}[DiagramType];
