import type { ComponentRole } from '@/types/content';
import type { DiagramExample } from './types';

/**
 * Renderer-neutral form of a diagram. Every type is turned into these structures by its
 * registry entry; the graph view (Vue Flow) and the list view (mobile, SSR, screen
 * readers) both render from them, so they always show the same content.
 */

export type DiagramNode = {
    id: string;
    ja: string;
    romaji?: string;
    /** Meaning or name of the element, in Vietnamese. */
    vi: string;
    role?: ComponentRole;
    particle?: string;
    explanation?: string;
    example?: DiagramExample;
    /** Short extra tag, e.g. "Chủ ngữ của câu" or "thể て". */
    badge?: string;
    optional?: boolean;
};

export type EdgeKind = 'benefit' | 'link' | 'step' | 'sequence';

export type DiagramEdge = {
    id: string;
    source: string;
    target: string;
    label?: string;
    ja?: string;
    kind: EdgeKind;
    /** Leave/enter a node on this side instead of the node's default side. */
    sourceSide?: Side;
    targetSide?: Side;
    /** Put the label at this end of a curve under the row, not in the middle of it. */
    labelEnd?: 'source' | 'target';
};

export type Side = 'top' | 'bottom' | 'left' | 'right';

export type NodePlacement = {
    x: number;
    y: number;
    source: Side;
    target: Side;
};

export type DiagramGraph = {
    nodes: DiagramNode[];
    edges: DiagramEdge[];
    /** Computed layout for the graph view; never stored with the content. */
    placement: Record<string, NodePlacement>;
    /** Narrower cards, for one-row layouts (sentence order). */
    compact?: boolean;
};

/** Vertical outline used by the list view. */
export type OutlineBlock =
    | { kind: 'node'; node: DiagramNode }
    | { kind: 'arrow'; label?: string; ja?: string; emphasis?: boolean }
    | { kind: 'group'; title: string; blocks: OutlineBlock[] }
    | {
          kind: 'links';
          title: string;
          links: {
              from: DiagramNode;
              to: DiagramNode;
              label: string;
              ja?: string;
          }[];
      };

export type DiagramOutline = {
    sentence?: DiagramExample;
    /** Lays nodes side by side on wide screens (sentence order). */
    inline?: boolean;
    blocks: OutlineBlock[];
    notes: string[];
};

/** Node ids joined to `id` by an edge (both directions). */
export function neighbours(edges: DiagramEdge[], id: string): Set<string> {
    const ids = new Set<string>();

    for (const edge of edges) {
        if (edge.source === id) {
            ids.add(edge.target);
        }
        if (edge.target === id) {
            ids.add(edge.source);
        }
    }

    return ids;
}
