/**
 * Furigana markup for a dictionary word: the kana it shares with its reading at either end
 * stays as it is, so 飼います / かいます gives "{飼|か}います" and the reading sits over the kanji.
 */
export function wordFurigana(word: {
    kanji: string | null;
    hiragana: string | null;
    katakana: string | null;
}): string {
    const reading = word.hiragana ?? word.katakana ?? '';
    if (word.kanji === null || word.kanji === reading) {
        return word.kanji ?? reading;
    }
    if (reading === '') {
        return word.kanji;
    }

    const kanji = Array.from(word.kanji);
    const kana = Array.from(reading);
    const shortest = Math.min(kanji.length, kana.length);
    let end = 0;
    while (
        end < shortest - 1 &&
        kanji[kanji.length - 1 - end] === kana[kana.length - 1 - end]
    ) {
        end++;
    }
    let start = 0;
    while (start < shortest - end - 1 && kanji[start] === kana[start]) {
        start++;
    }

    return [
        kanji.slice(0, start).join(''),
        `{${kanji.slice(start, kanji.length - end).join('')}|${kana.slice(start, kana.length - end).join('')}}`,
        kanji.slice(kanji.length - end).join(''),
    ].join('');
}
