<?php

use App\Domain\Shared\Cache\ContentCache;
use Illuminate\Support\Collection;

/** True when the value holds no objects anywhere. */
function isPlainData(mixed $value): bool
{
    if (is_object($value)) {
        return false;
    }

    return ! is_array($value) || collect($value)->every(fn ($item) => isPlainData($item));
}

it('turns collections and other objects into plain data', function () {
    $value = ContentCache::toPlainData([
        'list' => new Collection([['a' => 1], ['a' => 2]]),
        'nested' => ['when' => new DateTimeImmutable('2026-01-01'), 'number' => 1.0],
        'text' => 'x',
    ]);

    expect(isPlainData($value))->toBeTrue()
        ->and($value['list'])->toBe([['a' => 1], ['a' => 2]])
        ->and($value['nested']['number'])->toBe(1.0);
});

it('keeps scalars and null as they are', function () {
    expect(ContentCache::toPlainData('<xml/>'))->toBe('<xml/>')
        ->and(ContentCache::toPlainData(null))->toBeNull()
        ->and(ContentCache::toPlainData(3))->toBe(3);
});
