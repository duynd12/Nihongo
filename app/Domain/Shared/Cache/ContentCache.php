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
 */
final class ContentCache
{
    private const string TAG = 'content';

    private const int TTL_SECONDS = 3600;

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function remember(string $key, Closure $callback): mixed
    {
        return self::store()->remember('content:'.$key, self::TTL_SECONDS, $callback);
    }

    public static function flush(): void
    {
        self::store()->flush();
    }

    private static function store(): Repository
    {
        return Cache::tags([self::TAG]);
    }
}
