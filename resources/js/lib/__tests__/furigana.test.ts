import { describe, expect, it } from 'vite-plus/test';
import fixtures from '../../../../tests/fixtures/furigana.json';
import {
    furiganaPlainText,
    furiganaReading,
    isValidFurigana,
    parseFurigana,
} from '@/lib/furigana';

describe('parseFurigana (shared fixtures with the PHP parser)', () => {
    it.each(fixtures.map((fixture) => [fixture.name, fixture] as const))(
        '%s',
        (_name, fixture) => {
            expect(parseFurigana(fixture.input)).toEqual(fixture.segments);
            expect(furiganaPlainText(fixture.input)).toBe(fixture.plain);
            expect(furiganaReading(fixture.input)).toBe(fixture.reading);
            expect(isValidFurigana(fixture.input)).toBe(fixture.valid);
        },
    );
});
