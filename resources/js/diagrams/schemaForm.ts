import type { DiagramType } from './types';
import { commonDiagramSchema, diagramSchemas } from './validate';

/**
 * Reads the diagram JSON Schemas so the CMS can build an editing form for any
 * diagram type from the same schema the validators use. Only the schema features
 * our schemas use are supported: object, map (additionalProperties), array,
 * string, boolean, enum and $ref (to common.json or to local $defs).
 */

export type JsonSchema = {
    type?: string;
    $ref?: string;
    $defs?: Record<string, JsonSchema>;
    properties?: Record<string, JsonSchema>;
    required?: string[];
    additionalProperties?: boolean | JsonSchema;
    items?: JsonSchema;
    enum?: string[];
    description?: string;
    minItems?: number;
    maxItems?: number;
    maxLength?: number;
    pattern?: string;
};

/** A schema plus the document it lives in, so nested "#/$defs/…" refs resolve. */
export type SchemaNode = {
    schema: JsonSchema;
    doc: JsonSchema;
    /** Name of the last $def followed ("ja", "term", "id"…), used to pick a control. */
    refName: string | null;
};

export type FieldKind =
    | 'object'
    | 'map'
    | 'array'
    | 'enum'
    | 'string'
    | 'boolean';

const documents: Record<string, JsonSchema> = {
    'common.json': commonDiagramSchema as JsonSchema,
    ...Object.fromEntries(
        Object.entries(diagramSchemas).map(([type, schema]) => [
            `${type}.json`,
            schema as JsonSchema,
        ]),
    ),
};

export function rootNode(type: DiagramType): SchemaNode {
    const doc = diagramSchemas[type] as JsonSchema;

    return { schema: doc, doc, refName: null };
}

export function childNode(parent: SchemaNode, schema: JsonSchema): SchemaNode {
    return resolve({ schema, doc: parent.doc, refName: null });
}

/** Follows $ref chains; a description on the referring schema wins. */
export function resolve(node: SchemaNode): SchemaNode {
    let current = node;
    const description = node.schema.description;

    for (let guard = 0; current.schema.$ref && guard < 10; guard++) {
        const [file, pointer = ''] = current.schema.$ref.split('#');
        const doc = file ? documents[file] : current.doc;

        if (!doc) {
            throw new Error(`Unknown schema document "${file}".`);
        }

        const target = pointer
            .split('/')
            .filter(Boolean)
            .reduce<unknown>(
                (value, key) => (value as Record<string, unknown>)?.[key],
                doc,
            ) as JsonSchema | undefined;

        if (!target) {
            throw new Error(`Unresolvable $ref "${current.schema.$ref}".`);
        }

        current = {
            schema: target,
            doc,
            refName: pointer.split('/').at(-1) ?? null,
        };
    }

    return description && !current.schema.description
        ? { ...current, schema: { ...current.schema, description } }
        : current;
}

export function kindOf(node: SchemaNode): FieldKind {
    const { schema } = node;

    if (schema.enum) {
        return 'enum';
    }
    if (schema.type === 'array') {
        return 'array';
    }
    if (schema.type === 'boolean') {
        return 'boolean';
    }
    if (schema.type === 'object') {
        return schema.properties ? 'object' : 'map';
    }

    return 'string';
}

/** The smallest value that has every required part, used for "add" buttons. */
export function emptyValue(node: SchemaNode): unknown {
    const resolved = resolve(node);
    const { schema } = resolved;

    switch (kindOf(resolved)) {
        case 'enum':
            return schema.enum?.[0] ?? '';
        case 'boolean':
            return false;
        case 'map':
            return {};
        case 'array':
            return Array.from({ length: schema.minItems ?? 0 }, () =>
                emptyValue(childNode(resolved, schema.items ?? {})),
            );
        case 'object':
            return Object.fromEntries(
                (schema.required ?? []).map((key) => [
                    key,
                    emptyValue(
                        childNode(resolved, schema.properties?.[key] ?? {}),
                    ),
                ]),
            );
        default:
            return '';
    }
}

/** Vietnamese labels for schema property names; unknown names show as-is. */
const labels: Record<string, string> = {
    action: 'Hành động',
    actor: 'Người làm',
    base: 'Dạng gốc',
    benefit: 'Mũi tên lợi ích',
    connectors: 'Từ nối giữa các mốc',
    dimensions: 'Tiêu chí so sánh',
    events: 'Các mốc (theo thứ tự thời gian)',
    example: 'Ví dụ',
    examples: 'Câu ví dụ',
    explanation_vi: 'Giải thích',
    from: 'Từ (id)',
    grammar_slug: 'Slug trang ngữ pháp',
    id: 'Id',
    item: 'Thuộc mẫu (id)',
    items: 'Các mẫu được so sánh',
    ja: 'Tiếng Nhật',
    label_ja: 'Nhãn tiếng Nhật',
    label_vi: 'Nhãn tiếng Việt',
    links: 'Liên kết',
    notes_vi: 'Ghi chú',
    object: 'Tân ngữ',
    optional: 'Có thể lược bỏ',
    particle: 'Trợ từ đi kèm',
    paths: 'Các nhánh chia',
    perspective_vi: 'Góc nhìn của câu',
    receiver: 'Người nhận',
    relations: 'Quan hệ giữa các từ',
    result: 'Kết quả',
    role: 'Vai trò',
    romaji: 'Romaji',
    rule_vi: 'Quy tắc',
    sentence: 'Câu ví dụ',
    slots: 'Các ô của mẫu câu',
    steps: 'Các bước',
    subject: 'Chủ ngữ của câu là',
    to: 'Đến (id)',
    tokens: 'Các từ trong câu',
    values: 'Nội dung theo từng mẫu (id → chữ)',
    vi: 'Tiếng Việt',
};

export function labelFor(key: string): string {
    return labels[key] ?? key;
}

/** Japanese fields get the furigana-aware input. */
export function isJapanese(key: string, node: SchemaNode): boolean {
    return node.refName === 'ja' || key === 'ja' || key.endsWith('_ja');
}
