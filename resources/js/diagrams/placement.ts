import type { DiagramType } from './types';

/**
 * Which teaching step a diagram type illustrates. A diagram is shown inside that
 * section of the grammar page, or above the sections ("top") if the page has no such
 * section.
 */
const preferredSection: Record<DiagramType, string> = {
    action_flow: 'meaning',
    timeline: 'meaning',
    grammar_structure: 'formation',
    conjugation_flow: 'formation',
    sentence_analysis: 'components',
    comparison: 'comparison',
};

export function diagramSection(
    type: DiagramType,
    presentSections: Set<string>,
): string {
    const key = preferredSection[type];

    return presentSections.has(key) ? key : 'top';
}
