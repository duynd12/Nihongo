<?php

use App\Domain\Identity\Actions\SyncRolesAndPermissions;
use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

Artisan::command('roles:sync', function (SyncRolesAndPermissions $sync) {
    $sync();
    $this->info('Roles and permissions are in sync with the code.');
})->purpose('Sync roles and permissions from the enums into the database');

Artisan::command('user:role {email} {role}', function (string $email, string $role) {
    $target = Role::tryFrom($role);

    if ($target === null) {
        $this->error('Unknown role. Use one of: '.implode(', ', array_column(Role::cases(), 'value')));

        return 1;
    }

    $user = User::query()->where('email', $email)->first();

    if ($user === null) {
        $this->error("No user with email {$email}.");

        return 1;
    }

    $user->syncRoles([$target->value]);

    // Recorded in the application log until the audit_logs table exists (Phase 3).
    Log::notice('User role changed from the console', ['user_id' => $user->id, 'role' => $target->value]);

    $this->info("{$email} is now {$target->value}.");

    return 0;
})->purpose('Give a user exactly one role (student, editor or admin)');
