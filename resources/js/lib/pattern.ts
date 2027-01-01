import { furiganaPlainText } from '@/lib/furigana';
import type { ComponentRole } from '@/types/content';

/**
 * Splits a grammar pattern ("N1 は N2 です") into the parts its components describe, so each
 * part can carry its role colour. Text no component describes stays plain: a part is only
 * coloured when it stands on its own, never when it merely occurs inside another word
 * (the "で" in "です", the "N" in "N1").
 */
export type PatternPart = {
    text: string;
    role: ComponentRole | null;
    label: string | null;
};

type Component = { text_ja: string; role: ComponentRole; role_label: string };

const KANA = /[\u3040-\u30ff]/u;
const LATIN = /[A-Za-z0-9]/u;

/** True when a and b belong to the same word, so a part must not end between them. */
const joined = (a: string | undefined, b: string | undefined) =>
    a !== undefined &&
    b !== undefined &&
    ((KANA.test(a) && KANA.test(b)) || (LATIN.test(a) && LATIN.test(b)));

export function patternParts(
    pattern: string,
    components: Component[],
): PatternPart[] {
    const remaining = components
        .filter((component) => component.text_ja !== '')
        .sort((a, b) => b.text_ja.length - a.text_ja.length);
    const parts: PatternPart[] = [];
    let plain = '';
    let index = 0;

    const flush = () => {
        if (plain !== '') {
            parts.push({ text: plain, role: null, label: null });
            plain = '';
        }
    };

    while (index < pattern.length) {
        const found = remaining.findIndex(({ text_ja }) => {
            const end = index + text_ja.length;

            return (
                pattern.startsWith(text_ja, index) &&
                !joined(pattern[index - 1], pattern[index]) &&
                !joined(pattern[end - 1], pattern[end])
            );
        });

        if (found >= 0) {
            const [component] = remaining.splice(found, 1);
            flush();
            parts.push({
                text: component.text_ja,
                role: component.role,
                label: component.role_label,
            });
            index += component.text_ja.length;
        } else {
            // A furigana group is one unit: never look for a part inside it.
            const end =
                pattern[index] === '{' ? pattern.indexOf('}', index) : -1;
            const next = end === -1 ? index + 1 : end + 1;
            plain += pattern.slice(index, next);
            index = next;
        }
    }
    flush();

    return parts;
}

/** Long patterns need smaller type to stay on one or two lines. */
export const isLongPattern = (pattern: string) =>
    furiganaPlainText(pattern).length > 14;
