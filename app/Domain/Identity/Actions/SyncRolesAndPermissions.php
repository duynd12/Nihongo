<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use App\Domain\Identity\Enums\Permission;
use App\Domain\Identity\Enums\Role;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role as RoleModel;
use Spatie\Permission\PermissionRegistrar;

/**
 * Makes the roles/permissions tables match the enums exactly. Idempotent: safe to run
 * on every deploy. Permissions that are no longer defined in code are removed.
 */
final class SyncRolesAndPermissions
{
    public function __construct(private readonly PermissionRegistrar $registrar) {}

    public function __invoke(): void
    {
        $guard = config('auth.defaults.guard', 'web');

        // The permission cache outlives the tables (e.g. after migrate:fresh), so never
        // resolve names against a cached list that may describe a different database state.
        $this->registrar->forgetCachedPermissions();

        DB::transaction(function () use ($guard): void {
            foreach (Permission::cases() as $permission) {
                PermissionModel::findOrCreate($permission->value, $guard);
            }

            PermissionModel::query()
                ->where('guard_name', $guard)
                ->whereNotIn('name', Permission::values())
                ->delete();

            // findOrCreate() cached the list as it was before the inserts above.
            $this->registrar->forgetCachedPermissions();

            foreach (Role::cases() as $role) {
                RoleModel::findOrCreate($role->value, $guard)->syncPermissions(
                    array_map(fn (Permission $permission) => $permission->value, $role->permissions()),
                );
            }
        });

        $this->registrar->forgetCachedPermissions();
    }
}
