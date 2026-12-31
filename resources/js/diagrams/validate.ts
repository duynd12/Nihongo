import Ajv2020 from 'ajv/dist/2020';
import type { ErrorObject, ValidateFunction } from 'ajv/dist/2020';
import actionFlow from '../../diagram-schemas/action_flow.json';
import common from '../../diagram-schemas/common.json';
import comparison from '../../diagram-schemas/comparison.json';
import conjugationFlow from '../../diagram-schemas/conjugation_flow.json';
import grammarStructure from '../../diagram-schemas/grammar_structure.json';
import sentenceAnalysis from '../../diagram-schemas/sentence_analysis.json';
import timeline from '../../diagram-schemas/timeline.json';
export { common as commonDiagramSchema };
import { furiganaPlainText, isValidFurigana } from '@/lib/furigana';
import type {
    ComparisonDefinition,
    ConjugationFlowDefinition,
    DiagramLink,
    DiagramType,
    TimelineDefinition,
    SentenceAnalysisDefinition,
} from './types';

/**
 * Frontend twin of app/Domain/Grammar/Diagrams/DiagramValidator.php: the same JSON
 * Schemas, then the same semantic rules with the same error codes. Both are run
 * against tests/fixtures/diagrams/cases.json. A diagram that fails is not rendered.
 */

export type DiagramErrorCode =
    | 'schema'
    | 'duplicate_id'
    | 'unknown_reference'
    | 'self_link'
    | 'missing_value'
    | 'invalid_furigana'
    | 'tokens_mismatch'
    | 'timeline_order';

export type DiagramError = {
    path: string;
    code: DiagramErrorCode;
    message: string;
};

export const diagramSchemas: Record<DiagramType, object> = {
    action_flow: actionFlow,
    grammar_structure: grammarStructure,
    conjugation_flow: conjugationFlow,
    comparison,
    sentence_analysis: sentenceAnalysis,
    timeline,
};

const IGNORED_IN_SENTENCE = /[\s\u3000。、？！?!.,「」]/gu;

let compiled: Partial<Record<DiagramType, ValidateFunction>> | null = null;

function schemaValidator(type: DiagramType): ValidateFunction {
    if (compiled === null) {
        const ajv = new Ajv2020({ allErrors: false, strict: true });
        ajv.addSchema(common);
        compiled = {};
        for (const [name, schema] of Object.entries(diagramSchemas)) {
            compiled[name as DiagramType] = ajv.compile(schema);
        }
    }

    return compiled[type] as ValidateFunction;
}

export function isDiagramType(value: unknown): value is DiagramType {
    return typeof value === 'string' && Object.hasOwn(diagramSchemas, value);
}

export function validateDiagram(
    type: string,
    definition: unknown,
): DiagramError[] {
    if (!isDiagramType(type)) {
        return [
            {
                path: '',
                code: 'schema',
                message: `Unknown diagram type "${type}".`,
            },
        ];
    }

    const validate = schemaValidator(type);
    if (!validate(definition)) {
        return (validate.errors ?? []).map((error: ErrorObject) => ({
            path: error.instancePath,
            code: 'schema',
            message: schemaMessageVi(error),
        }));
    }

    // Semantic rules assume the structure is right, as on the server.
    return [
        ...furiganaErrors(definition, ''),
        ...semanticErrors(type, definition as never),
    ];
}

function furiganaErrors(node: unknown, path: string): DiagramError[] {
    if (typeof node === 'string') {
        return isValidFurigana(node)
            ? []
            : [
                  {
                      path,
                      code: 'invalid_furigana',
                      message: 'Furigana markup is incomplete.',
                  },
              ];
    }

    if (node !== null && typeof node === 'object') {
        return Object.entries(node).flatMap(([key, value]) =>
            furiganaErrors(value, `${path}/${key}`),
        );
    }

    return [];
}

type Definitions = {
    action_flow: {
        actor: { id: string };
        receiver: { id: string };
        action: { id: string };
        object?: { id: string };
    };
    grammar_structure: { slots: { id: string }[]; links?: DiagramLink[] };
    conjugation_flow: ConjugationFlowDefinition;
    comparison: ComparisonDefinition;
    sentence_analysis: SentenceAnalysisDefinition;
    timeline: TimelineDefinition;
};

function semanticErrors<T extends DiagramType>(
    type: T,
    d: Definitions[T],
): DiagramError[] {
    switch (type) {
        case 'action_flow': {
            const def = d as Definitions['action_flow'];
            return uniqueIds([
                ['/actor/id', def.actor.id],
                ['/receiver/id', def.receiver.id],
                ['/action/id', def.action.id],
                ...(def.object
                    ? [['/object/id', def.object.id] as [string, string]]
                    : []),
            ]);
        }
        case 'grammar_structure': {
            const def = d as Definitions['grammar_structure'];
            return graphErrors(def.slots, 'slots', def.links ?? [], 'links');
        }
        case 'sentence_analysis': {
            const def = d as SentenceAnalysisDefinition;
            return [
                ...graphErrors(
                    def.tokens,
                    'tokens',
                    def.relations ?? [],
                    'relations',
                ),
                ...tokensSpellSentence(def),
            ];
        }
        case 'timeline': {
            const def = d as TimelineDefinition;
            return [
                ...graphErrors(
                    def.events,
                    'events',
                    def.connectors ?? [],
                    'connectors',
                ),
                ...timelineRunsForward(def),
            ];
        }
        case 'conjugation_flow':
            return conjugationErrors(d as ConjugationFlowDefinition);
        case 'comparison':
            return comparisonErrors(d as ComparisonDefinition);
        default:
            return [];
    }
}

function uniqueIds(idsByPath: [string, string][]): DiagramError[] {
    const seen = new Set<string>();
    const errors: DiagramError[] = [];

    for (const [path, id] of idsByPath) {
        if (seen.has(id)) {
            errors.push({
                path,
                code: 'duplicate_id',
                message: `Id "${id}" is used more than once.`,
            });
        }
        seen.add(id);
    }

    return errors;
}

function graphErrors(
    nodes: { id: string }[],
    nodesKey: string,
    links: DiagramLink[],
    linksKey: string,
): DiagramError[] {
    const ids = nodes.map((node, i): [string, string] => [
        `/${nodesKey}/${i}/id`,
        node.id,
    ]);
    const known = new Set(nodes.map((node) => node.id));
    const errors = uniqueIds(ids);

    links.forEach((link, i) => {
        for (const end of ['from', 'to'] as const) {
            if (!known.has(link[end])) {
                errors.push({
                    path: `/${linksKey}/${i}/${end}`,
                    code: 'unknown_reference',
                    message: `No element with id "${link[end]}".`,
                });
            }
        }
        if (link.from === link.to) {
            errors.push({
                path: `/${linksKey}/${i}`,
                code: 'self_link',
                message: 'A link must join two different elements.',
            });
        }
    });

    return errors;
}

function normaliseSentence(markup: string): string {
    return furiganaPlainText(markup).replace(IGNORED_IN_SENTENCE, '');
}

function tokensSpellSentence(def: SentenceAnalysisDefinition): DiagramError[] {
    const tokens = def.tokens
        .map((token) => normaliseSentence(token.ja))
        .join('');

    return tokens === normaliseSentence(def.sentence.ja)
        ? []
        : [
              {
                  path: '/tokens',
                  code: 'tokens_mismatch',
                  message:
                      'The tokens, joined in order, must spell the sentence.',
              },
          ];
}

function timelineRunsForward(def: TimelineDefinition): DiagramError[] {
    const position = new Map(def.events.map((event, i) => [event.id, i]));
    const errors: DiagramError[] = [];

    (def.connectors ?? []).forEach((connector, i) => {
        const from = position.get(connector.from);
        const to = position.get(connector.to);
        if (from !== undefined && to !== undefined && from >= to) {
            errors.push({
                path: `/connectors/${i}`,
                code: 'timeline_order',
                message:
                    'A connector must go from an earlier event to a later one.',
            });
        }
    });

    return errors;
}

function conjugationErrors(def: ConjugationFlowDefinition): DiagramError[] {
    const ids: [string, string][] = [];

    def.paths.forEach((path, p) => {
        ids.push(
            [`/paths/${p}/id`, path.id],
            [`/paths/${p}/base/id`, path.base.id],
        );
        path.steps.forEach((step, s) =>
            ids.push([`/paths/${p}/steps/${s}/result/id`, step.result.id]),
        );
    });

    return uniqueIds(ids);
}

function comparisonErrors(def: ComparisonDefinition): DiagramError[] {
    const items = def.items.map((item) => item.id);
    const errors = uniqueIds([
        ...def.items.map((item, i): [string, string] => [
            `/items/${i}/id`,
            item.id,
        ]),
        ...def.dimensions.map((dim, i): [string, string] => [
            `/dimensions/${i}/id`,
            dim.id,
        ]),
    ]);

    def.dimensions.forEach((dimension, i) => {
        for (const key of Object.keys(dimension.values)) {
            if (!items.includes(key)) {
                errors.push({
                    path: `/dimensions/${i}/values/${key}`,
                    code: 'unknown_reference',
                    message: `No item with id "${key}".`,
                });
            }
        }
        for (const item of items) {
            if (!Object.hasOwn(dimension.values, item)) {
                errors.push({
                    path: `/dimensions/${i}/values`,
                    code: 'missing_value',
                    message: `No value for item "${item}".`,
                });
            }
        }
    });

    (def.examples ?? []).forEach((example, i) => {
        if (!items.includes(example.item)) {
            errors.push({
                path: `/examples/${i}/item`,
                code: 'unknown_reference',
                message: `No item with id "${example.item}".`,
            });
        }
    });

    return errors;
}

/** Editors read these messages, so schema errors are explained in Vietnamese. */
function schemaMessageVi(error: ErrorObject): string {
    const p = error.params as Record<string, unknown>;

    switch (error.keyword) {
        case 'required':
            return `Thiếu trường bắt buộc "${String(p.missingProperty)}".`;
        case 'additionalProperties':
            return `Trường "${String(p.additionalProperty)}" không được phép ở đây.`;
        case 'minLength':
            return 'Không được để trống.';
        case 'maxLength':
            return `Dài quá ${String(p.limit)} ký tự.`;
        case 'minItems':
            return `Cần ít nhất ${String(p.limit)} mục.`;
        case 'maxItems':
            return `Tối đa ${String(p.limit)} mục.`;
        case 'minProperties':
            return `Cần ít nhất ${String(p.limit)} giá trị.`;
        case 'pattern':
            return 'Sai định dạng (id: chữ thường, số, gạch dưới, bắt đầu bằng chữ; slug: chữ thường nối bằng gạch ngang).';
        case 'enum':
            return 'Giá trị không nằm trong danh sách cho phép.';
        case 'type':
            return `Sai kiểu dữ liệu (cần ${String(p.type)}).`;
        default:
            return error.message ?? 'Cấu trúc không hợp lệ.';
    }
}
