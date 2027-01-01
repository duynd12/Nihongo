import { describe, expect, it } from 'vitest';
import type { ComponentRole } from '@/types/content';
import { patternParts } from '../pattern';

const part = (text_ja: string, role: ComponentRole) => ({
    text_ja,
    role,
    role_label: role,
});
const shape = (...args: Parameters<typeof patternParts>) =>
    patternParts(...args).map((p) => [p.text, p.role]);

describe('patternParts', () => {
    it('gives each part its role and keeps the spaces', () => {
        expect(
            shape('N1 は N2 です', [
                part('N1', 'topic'),
                part('は', 'particle'),
                part('N2', 'predicate'),
                part('です', 'copula'),
            ]),
        ).toEqual([
            ['N1', 'topic'],
            [' ', null],
            ['は', 'particle'],
            [' ', null],
            ['N2', 'predicate'],
            [' ', null],
            ['です', 'copula'],
        ]);
    });

    it('does not colour a part that is only a piece of another word', () => {
        expect(
            shape('N1 です', [part('N', 'topic'), part('で', 'particle')]),
        ).toEqual([['N1 です', null]]);
    });

    it('never splits a furigana group', () => {
        expect(
            shape('{場所|ばしょ} へ {行|い}きます', [
                part('ばしょ', 'place'),
                part('へ', 'particle'),
                part('{行|い}きます', 'action'),
            ]),
        ).toEqual([
            ['{場所|ばしょ} ', null],
            ['へ', 'particle'],
            [' ', null],
            ['{行|い}きます', 'action'],
        ]);
    });

    it('loses no text when nothing matches', () => {
        expect(shape('～と {言|い}います', [])).toEqual([
            ['～と {言|い}います', null],
        ]);
    });
});
