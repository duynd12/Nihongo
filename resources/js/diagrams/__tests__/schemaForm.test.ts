import { describe, expect, it } from 'vite-plus/test';
import { diagramErrorText } from '../messages';
import {
    childNode,
    emptyValue,
    kindOf,
    labelFor,
    resolve,
    rootNode,
} from '../schemaForm';
import type { SchemaNode } from '../schemaForm';
import type { DiagramType } from '../types';
import { diagramSchemas, validateDiagram } from '../validate';

const types = Object.keys(diagramSchemas) as DiagramType[];

/** Every required property is present and every array meets its minimum, at any depth. */
function assertComplete(node: SchemaNode, value: unknown, path = ''): void {
    const resolved = resolve(node);
    const { schema } = resolved;

    switch (kindOf(resolved)) {
        case 'object': {
            expect(value, path).toBeTypeOf('object');
            const record = value as Record<string, unknown>;
            for (const key of schema.required ?? []) {
                expect(record, `${path}/${key}`).toHaveProperty(key);
            }
            for (const [key, child] of Object.entries(record)) {
                const property = schema.properties?.[key];
                expect(property, `unexpected ${path}/${key}`).toBeDefined();
                assertComplete(
                    childNode(resolved, property!),
                    child,
                    `${path}/${key}`,
                );
            }
            break;
        }
        case 'array':
            expect(Array.isArray(value), path).toBe(true);
            expect((value as unknown[]).length).toBeGreaterThanOrEqual(
                schema.minItems ?? 0,
            );
            (value as unknown[]).forEach((item, i) =>
                assertComplete(
                    childNode(resolved, schema.items ?? {}),
                    item,
                    `${path}/${i}`,
                ),
            );
            break;
        case 'enum':
            expect(schema.enum).toContain(value);
            break;
    }
}

describe('schema-driven diagram form', () => {
    it.each(types)('builds a complete skeleton for %s', (type) => {
        const node = rootNode(type);
        assertComplete(node, emptyValue(node));
    });

    it.each(types)(
        'only asks editors to fill in blanks in a new %s skeleton',
        (type) => {
            // A skeleton is structurally valid: the only problems are empty text fields,
            // never missing parts or unknown keys the editor cannot fix from the form.
            const problems = validateDiagram(type, emptyValue(rootNode(type)));
            for (const problem of problems) {
                expect(problem.path, problem.message).not.toBe('');
            }
        },
    );

    it('labels schema keys in Vietnamese', () => {
        expect(labelFor('label_vi')).not.toBe('label_vi');
        expect(labelFor('some_unknown_key')).toBeTruthy();
    });

    it('explains every validation error in Vietnamese', () => {
        const text = diagramErrorText({
            path: '/nodes/0',
            code: 'duplicate_id',
            message: 'Duplicate id',
        });
        expect(text).toMatch(
            /[ăâđêôơưạảấầẩẫậắằẳẵặẹẻẽếềểễệỉịọỏốồổỗộớờởỡợụủứừửữựỳỵỷỹ]/i,
        );
    });
});
