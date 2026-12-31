/**
 * Furigana markup parser: "{漢字|かんじ}" marks a base text and its reading. Anything that
 * is not a complete group is kept as literal text. Mirrors
 * app/Domain/Shared/Furigana/FuriganaParser.php; both are tested against
 * tests/fixtures/furigana.json.
 */
export type FuriganaSegment = { text: string; reading: string | null };

const GROUP = /\{([^{}|\r\n]+)\|([^{}|\r\n]+)\}/gu;

export function parseFurigana(markup: string): FuriganaSegment[] {
    const segments: FuriganaSegment[] = [];
    let offset = 0;

    for (const match of markup.matchAll(GROUP)) {
        const start = match.index;

        if (start > offset) {
            segments.push({ text: markup.slice(offset, start), reading: null });
        }

        segments.push({ text: match[1], reading: match[2] });
        offset = start + match[0].length;
    }

    if (offset < markup.length) {
        segments.push({ text: markup.slice(offset), reading: null });
    }

    return segments;
}

/** Base text only. */
export function furiganaPlainText(markup: string): string {
    return parseFurigana(markup)
        .map((segment) => segment.text)
        .join('');
}

/** Full reading: ruby readings replace their base text. */
export function furiganaReading(markup: string): string {
    return parseFurigana(markup)
        .map((segment) => segment.reading ?? segment.text)
        .join('');
}

/** True when there are no stray braces or pipes outside complete groups. */
export function isValidFurigana(markup: string): boolean {
    return parseFurigana(markup).every(
        (segment) => segment.reading !== null || !/[{}|]/u.test(segment.text),
    );
}
