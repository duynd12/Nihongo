<?php

declare(strict_types=1);

namespace App\Domain\Cms\Snapshots;

use App\Domain\Shared\Furigana\FuriganaParser;
use Closure;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Shared helpers for snapshotters. */
final class SnapshotRules
{
    public const string SLUG = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** Validation closure: Japanese text with optional {漢字|かんじ} furigana markup. */
    public static function furigana(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (is_string($value) && ! app(FuriganaParser::class)->isValid($value)) {
                $fail('Cú pháp furigana không hợp lệ. Dùng dạng {漢字|かんじ}.');
            }
        };
    }

    /**
     * Replace all child rows of a has-many relation, keeping list order in sort_order.
     *
     * @param  HasMany<*, *>  $relation
     * @param  array<int, array<string, mixed>>  $rows
     */
    public static function replaceChildren(HasMany $relation, array $rows, bool $sorted = true): void
    {
        $relation->delete();

        foreach (array_values($rows) as $index => $row) {
            $relation->create($sorted ? [...$row, 'sort_order' => $index] : $row);
        }
    }

    /**
     * Keep only the given keys of each row, filling missing ones with null.
     *
     * @param  list<string>  $keys
     * @return list<array<string, mixed>>
     */
    public static function rows(mixed $rows, array $keys): array
    {
        if (! is_array($rows)) {
            return [];
        }

        return array_values(array_map(
            fn ($row) => array_combine($keys, array_map(fn ($key) => is_array($row) ? ($row[$key] ?? null) : null, $keys)),
            $rows,
        ));
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $keys
     * @return array<string, mixed>
     */
    public static function only(array $data, array $keys): array
    {
        return array_combine($keys, array_map(fn ($key) => $data[$key] ?? null, $keys));
    }
}
