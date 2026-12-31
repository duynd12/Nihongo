<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Identity\Actions\SyncRolesAndPermissions;
use Illuminate\Database\Seeder;

/** Safe to run in every environment, including production deploys. */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(SyncRolesAndPermissions $sync): void
    {
        $sync();
    }
}
