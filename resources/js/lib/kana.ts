/** Kana helpers for listening and pronunciation practice. */

const toHiragana = (text: string) =>
    text.replace(/[ァ-ヶ]/gu, (c) =>
        String.fromCodePoint((c.codePointAt(0) ?? 0) - 0x60),
    );

/** Spelling differences that do not change the word: width, kana type, spaces, marks. */
export function normalizeJapanese(text: string): string {
    return toHiragana(text.normalize('NFKC'))
        .toLowerCase()
        .replace(/[\s~〜～、。，．・…!?,.「」[\]［］()（）]/gu, '');
}

/** Romaji with long vowels written one way: "gakkō", "gakkou" and "gakkoo" are equal. */
export function normalizeRomaji(text: string): string {
    return text
        .toLowerCase()
        .replace(/ā/gu, 'aa')
        .replace(/ī/gu, 'ii')
        .replace(/ū/gu, 'uu')
        .replace(/ē/gu, 'ee')
        .replace(/ō/gu, 'ou')
        .replace(/oo/gu, 'ou')
        .replace(/[^a-z]/gu, '');
}

type Spellings = { kanji: string | null; kana: string; romaji: string };

/** True when what the learner typed (kana, kanji or romaji) is the word. */
export function isSameWord(typed: string, word: Spellings): boolean {
    const japanese = normalizeJapanese(typed);

    if (japanese === '') {
        return false;
    }

    return (
        [word.kanji, word.kana].some(
            (form) => form !== null && normalizeJapanese(form) === japanese,
        ) ||
        (/^[a-zāīūēō\s'-]+$/iu.test(typed.trim()) &&
            normalizeRomaji(typed) === normalizeRomaji(word.romaji))
    );
}

/** Splits kana into morae (beats): "きょう" → ["きょ", "う"]. */
export function morae(kana: string): string[] {
    return (
        kana
            .replace(/[^ぁ-ゖァ-ヶー]/gu, '')
            .match(/.[ゃゅょぁぃぅぇぉゎャュョァィゥェォヮ]*/gu) ?? []
    );
}

/**
 * Which morae are high in standard (Tokyo) Japanese. Accent 0 = no drop; n = the pitch
 * drops after mora n.
 */
export function pitchPattern(count: number, accent: number): boolean[] {
    return Array.from({ length: count }, (_, i) =>
        accent === 1 ? i === 0 : i > 0 && (accent === 0 || i < accent),
    );
}
