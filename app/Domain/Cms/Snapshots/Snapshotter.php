<?php

declare(strict_types=1);

namespace App\Domain\Cms\Snapshots;

use Illuminate\Database\Eloquent\Model;

/**
 * Converts one content item (row + child records) to and from a plain-array snapshot.
 *
 * The snapshot has exactly the shape of the admin editor form, so the same array is
 * validated, stored in content_revisions, sent to the editor and applied on publish.
 *
 * @template TModel of Model
 */
interface Snapshotter
{
    /**
     * @param  TModel  $model
     * @return array<string, mixed>
     */
    public function snapshot(Model $model): array;

    /**
     * Validation rules for a submitted snapshot.
     *
     * @param  TModel|null  $model  null when creating
     * @param  array<string, mixed>  $input  the data being validated
     * @return array<string, mixed>
     */
    public function rules(?Model $model, array $input): array;

    /**
     * Canonical form of validated input: every key present, lists re-indexed.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function normalize(array $validated): array;

    /**
     * Write the snapshot to the live row and its child records. Callers wrap this in
     * a transaction; it never changes publication status.
     *
     * @param  TModel  $model
     * @param  array<string, mixed>  $snapshot
     */
    public function apply(Model $model, array $snapshot): void;

    /**
     * Editorial blockers that prevent publishing, as Vietnamese messages.
     *
     * @param  array<string, mixed>  $snapshot
     * @return list<string>
     */
    public function publishProblems(array $snapshot): array;

    /** @param array<string, mixed> $snapshot */
    public function label(array $snapshot): string;
}
