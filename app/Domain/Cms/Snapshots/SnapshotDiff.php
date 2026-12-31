<?php

declare(strict_types=1);

namespace App\Domain\Cms\Snapshots;

use Illuminate\Support\Str;

/**
 * Field-level differences between two snapshots, for reviewers ("what will change
 * if I publish this?"). Nested values are compared by dotted path; diagram
 * definitions and other deep structures are compared as one unit.
 */
final class SnapshotDiff
{
    private const int MAX_DEPTH = 3;

    private const int MAX_TEXT = 300;

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @return list<array{path: string, before: string|null, after: string|null}>
     */
    public static function between(array $before, array $after): array
    {
        $changes = [];
        self::walk($before, $after, '', 0, $changes);

        return $changes;
    }

    /**
     * @param  list<array{path: string, before: string|null, after: string|null}>  $changes
     */
    private static function walk(mixed $before, mixed $after, string $path, int $depth, array &$changes): void
    {
        if ($before === $after) {
            return;
        }

        if (is_array($before) && is_array($after) && $depth < self::MAX_DEPTH && ! str_ends_with($path, 'definition')) {
            foreach (array_unique([...array_keys($before), ...array_keys($after)]) as $key) {
                self::walk($before[$key] ?? null, $after[$key] ?? null, ltrim("{$path}.{$key}", '.'), $depth + 1, $changes);
            }

            return;
        }

        $changes[] = ['path' => $path, 'before' => self::show($before), 'after' => self::show($after)];
    }

    private static function show(mixed $value): ?string
    {
        if ($value === null || $value === '' || $value === []) {
            return null;
        }

        $text = is_scalar($value) ? (string) $value : (string) json_encode($value, JSON_UNESCAPED_UNICODE);

        return Str::limit($text, self::MAX_TEXT);
    }
}
