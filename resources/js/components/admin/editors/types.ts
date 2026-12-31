import type { Option } from '@/types/admin';

/** Validation errors from the server, keyed by dotted path (e.g. "examples.0.sentence_ja"). */
export type FieldErrors = Record<string, string>;

export type EditorOptions = Record<string, Option[]>;

/** A blank row of the given keys. */
export function blankRow<K extends string>(
    keys: readonly K[],
    defaults: Partial<Record<K, unknown>> = {},
): Record<K, unknown> {
    return Object.fromEntries(
        keys.map((key) => [key, defaults[key] ?? null]),
    ) as Record<K, unknown>;
}
