import { describe, expect, it } from 'vite-plus/test';
import { diagramRegistry } from '../registry';
import type { SentenceAnalysisDefinition } from '../types';

const ends = (relations: [string, string][]) =>
    diagramRegistry.sentence_analysis.graph!({
        tokens: ['a', 'b', 'c'].map((id) => ({ id, ja: id, vi: id })),
        relations: relations.map(([from, to]) => ({
            from,
            to,
            label_vi: 'x',
        })),
    } as unknown as SentenceAnalysisDefinition).edges.map(
        (edge) => edge[edge.labelEnd ?? 'target'],
    );

describe('labels of links under a row', () => {
    it('puts each label below a different word, so they never overlap', () => {
        expect(
            ends([
                ['c', 'a'],
                ['c', 'b'],
            ]),
        ).toEqual(['a', 'b']);
        expect(
            ends([
                ['a', 'c'],
                ['b', 'c'],
            ]),
        ).toEqual(['a', 'b']);
    });
});
