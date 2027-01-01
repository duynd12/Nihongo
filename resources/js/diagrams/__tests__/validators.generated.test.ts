/// <reference types="node" />
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { expect, it } from 'vite-plus/test';

it('has compiled validators that match the JSON Schemas', () => {
    const fresh = execFileSync(
        'node',
        ['scripts/build-diagram-validators.mjs', '--stdout'],
        { encoding: 'utf8', maxBuffer: 10_000_000 },
    );
    const committed = readFileSync(
        'resources/js/diagrams/generated/validators.js',
        'utf8',
    );

    // Fails? Run: npm run build:validators
    expect(committed.replaceAll('\r\n', '\n') === fresh).toBe(true);
});
