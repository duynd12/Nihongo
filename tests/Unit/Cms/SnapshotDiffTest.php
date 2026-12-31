<?php

use App\Domain\Cms\Snapshots\SnapshotDiff;

it('reports only changed fields, by dotted path', function () {
    $before = ['title_vi' => 'Cũ', 'slug' => 'a', 'examples' => [['sentence_ja' => 'あ', 'note' => null]]];
    $after = ['title_vi' => 'Mới', 'slug' => 'a', 'examples' => [['sentence_ja' => 'い', 'note' => null]]];

    expect(SnapshotDiff::between($before, $after))->toBe([
        ['path' => 'title_vi', 'before' => 'Cũ', 'after' => 'Mới'],
        ['path' => 'examples.0.sentence_ja', 'before' => 'あ', 'after' => 'い'],
    ]);
});

it('reports added and removed rows and keys', function () {
    $changes = SnapshotDiff::between(
        ['examples' => [['a' => 1]], 'old' => 'x'],
        ['examples' => [['a' => 1], ['a' => 2]], 'new' => 'y'],
    );

    expect(array_column($changes, 'path'))->toBe(['examples.1', 'old', 'new'])
        ->and($changes[0]['before'])->toBeNull()
        ->and($changes[1]['after'])->toBeNull();
});

it('compares diagram definitions as one unit and shortens long values', function () {
    $changes = SnapshotDiff::between(
        ['definition' => ['items' => [['id' => 'a']]], 'body_md' => str_repeat('a', 500)],
        ['definition' => ['items' => [['id' => 'b']]], 'body_md' => str_repeat('b', 500)],
    );

    expect(array_column($changes, 'path'))->toBe(['definition', 'body_md'])
        ->and(mb_strlen((string) $changes[1]['after']))->toBeLessThanOrEqual(303); // 300 characters plus the ellipsis
});

it('returns nothing for identical snapshots', function () {
    $snapshot = ['a' => 1, 'b' => ['c' => [1, 2]], 'd' => null];

    expect(SnapshotDiff::between($snapshot, $snapshot))->toBe([]);
});
