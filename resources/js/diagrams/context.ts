import type { ComputedRef, InjectionKey, Ref } from 'vue';
import { inject } from 'vue';

/** Shared state of one rendered diagram: selection and labels, for every view. */
export type DiagramContext = {
    roleLabels: Record<string, string>;
    selectedId: Ref<string | null>;
    /** Nodes joined to the selected node by an edge. */
    relatedIds: ComputedRef<Set<string>>;
    select: (id: string | null) => void;
    /** Unique prefix for element ids inside this diagram. */
    domId: string;
};

export const diagramContextKey: InjectionKey<DiagramContext> =
    Symbol('diagram');

export function useDiagramContext(): DiagramContext {
    const context = inject(diagramContextKey);

    if (!context) {
        throw new Error('Diagram components must be used inside DiagramHost.');
    }

    return context;
}
