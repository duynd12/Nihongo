<?php

use App\Domain\Identity\Actions\SyncRolesAndPermissions;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Spatie\Permission\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role as RoleModel;

it('stores every role and permission defined in code', function () {
    expect(RoleModel::pluck('name')->sort()->values()->all())
        ->toBe(collect(Role::cases())->pluck('value')->sort()->values()->all())
        ->and(PermissionModel::pluck('name')->sort()->values()->all())
        ->toBe(collect(Permission::values())->sort()->values()->all());
});

it('is idempotent and removes permissions that are no longer in code', function () {
    PermissionModel::create(['name' => 'legacy.permission', 'guard_name' => 'web']);

    app(SyncRolesAndPermissions::class)();
    app(SyncRolesAndPermissions::class)();

    expect(PermissionModel::where('name', 'legacy.permission')->exists())->toBeFalse()
        ->and(PermissionModel::count())->toBe(count(Permission::cases()))
        ->and(RoleModel::count())->toBe(count(Role::cases()));
});

it('follows the role and permission matrix', function (Role $role, array $allowed, array $denied) {
    $user = User::factory()->create()->assignRole($role->value);

    foreach ($allowed as $permission) {
        expect($user->can($permission->value))->toBeTrue("{$role->value} should have {$permission->value}");
    }

    foreach ($denied as $permission) {
        expect($user->can($permission->value))->toBeFalse("{$role->value} must not have {$permission->value}");
    }
})->with([
    'student' => [
        Role::Student,
        [Permission::TrackProgress],
        [Permission::AccessCms, Permission::CreateContent, Permission::PublishContent, Permission::ManageUsers],
    ],
    'editor' => [
        Role::Editor,
        [Permission::AccessCms, Permission::CreateContent, Permission::UpdateContent, Permission::PreviewContent,
            Permission::SubmitContent, Permission::ManageDiagrams, Permission::UploadMedia],
        [Permission::PublishContent, Permission::ArchiveContent, Permission::RestoreRevision,
            Permission::ManageUsers, Permission::ManageRoles, Permission::ManageSettings, Permission::ViewAuditLogs],
    ],
    'admin' => [
        Role::Admin,
        Permission::cases(),
        [],
    ],
]);

it('gives newly registered users the student role only', function () {
    $this->post(route('register.store'), [
        'name' => 'Học viên mới',
        'email' => 'new-student@example.com',
        'password' => 'a-Strong-passw0rd!',
        'password_confirmation' => 'a-Strong-passw0rd!',
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'new-student@example.com')->firstOrFail();

    expect($user->getRoleNames()->all())->toBe([Role::Student->value]);
});

it('shares roles and permissions with the frontend for the signed-in user only', function () {
    $this->get('/')->assertInertia(fn ($page) => $page
        ->where('auth.roles', [])
        ->where('auth.permissions', []));

    $editor = User::factory()->create()->assignRole(Role::Editor->value);

    $this->actingAs($editor)->get(route('dashboard'))->assertInertia(fn ($page) => $page
        ->where('auth.roles', [Role::Editor->value])
        ->where('auth.permissions', fn ($permissions) => collect($permissions)->contains(Permission::AccessCms->value)
            && ! collect($permissions)->contains(Permission::PublishContent->value)));
});

it('lets the console command assign exactly one valid role', function () {
    $user = User::factory()->create(['email' => 'promote@example.com'])->assignRole(Role::Student->value);

    $this->artisan('user:role', ['email' => 'promote@example.com', 'role' => 'editor'])->assertSuccessful();
    expect($user->fresh()->getRoleNames()->all())->toBe([Role::Editor->value]);

    $this->artisan('user:role', ['email' => 'promote@example.com', 'role' => 'superuser'])->assertFailed();
    $this->artisan('user:role', ['email' => 'missing@example.com', 'role' => 'admin'])->assertFailed();
    expect($user->fresh()->getRoleNames()->all())->toBe([Role::Editor->value]);
});
