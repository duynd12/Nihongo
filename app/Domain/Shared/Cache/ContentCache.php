<?php

declare(strict_types=1);

namespace App\Domain\Shared\Cache;

use Closure;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * Cache for published, user-independent content data (never whole responses: shared
 * Inertia props contain the signed-in user). Any change to a content model flushes it
 * (see AppServiceProvider). The TTL also bounds how long scheduled content
 * (published_at in the future) stays hidden after its publication time.
 *
 * Values are stored as plain JSON data (arrays and scalars). Objects such as
 * Collections must not reach the cache: the store refuses to unserialize classes
 * (config cache.serializable_classes = false) and would hand back broken objects.
 */
final class ContentCache
{
    private const string TAG = 'content';

    private const int TTL_SECONDS = 3600;

    private static bool $bypassed = false;

    /**
     * The callback's result is normalised to plain data, so a cached read and a fresh
     * read return exactly the same shape.
     *
     * @param  Closure(): mixed  $callback
     */
    public static function remember(string $key, Closure $callback): mixed
    {
        if (self::$bypassed) {
            return self::toPlainData($callback());
        }

        return self::store()->remember('content:'.$key, self::TTL_SECONDS, fn () => self::toPlainData($callback()));
    }

    /** JSON round trip: objects (Collections, resources, enums, dates) become arrays and scalars. */
    public static function toPlainData(mixed $value): mixed
    {
        if ($value === null || is_scalar($value)) {
            return $value;
        }

        return json_decode(json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION), true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * Run without reading or writing the cache. Used by draft previews, so
     * unpublished content can never end up in (or come from) the public cache.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function bypass(Closure $callback): mixed
    {
        $previous = self::$bypassed;
        self::$bypassed = true;

        try {
            return $callback();
        } finally {
            self::$bypassed = $previous;
        }
    }

    public static function flush(): void
    {
        // A draft preview changes nothing for real (it is rolled back), so the
        // public cache stays valid.
        if (self::$bypassed) {
            return;
        }

        self::store()->flush();
    }

    private static function store(): Repository
    {
        return Cache::tags([self::TAG]);
    }
}
