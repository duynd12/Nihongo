<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

/** Makes /up fail (HTTP 500) when the database or Redis is unreachable, for uptime monitors. */
final class CheckDependencies
{
    public function handle(DiagnosingHealth $event): void
    {
        DB::select('select 1');
        Redis::connection()->command('ping');
    }
}
