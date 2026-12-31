import { describe, expect, it } from 'vite-plus/test';
import cases from '../../../../tests/fixtures/diagrams/cases.json';
import { validateDiagram } from '../validate';

type Case = {
    name: string;
    type: string;
    errors: string[];
    definition: unknown;
};

describe('validateDiagram', () => {
    it.each((cases as Case[]).map((c) => [c.name, c] as const))(
        'matches the server validator: %s',
        (_name, testCase) => {
            const codes = [
                ...new Set(
                    validateDiagram(testCase.type, testCase.definition).map(
                        (e) => e.code,
                    ),
                ),
            ];

            expect(codes.sort()).toEqual([...testCase.errors].sort());
        },
    );

    it('rejects an unknown diagram type', () => {
        expect(validateDiagram('venn', {})[0]?.code).toBe('schema');
    });

    it('rejects non-object definitions', () => {
        expect(validateDiagram('timeline', null)[0]?.code).toBe('schema');
        expect(validateDiagram('timeline', 'x')[0]?.code).toBe('schema');
    });
});
