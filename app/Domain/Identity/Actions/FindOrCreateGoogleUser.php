<?php

declare(strict_types=1);

namespace App\Domain\Identity\Actions;

use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Maps a Google account to a local user: by Google id, then by email, else a new student.
 *
 * An account is matched by email only when both sides have verified it. Otherwise someone
 * could register a stranger's email with a password, wait for the stranger to use Google,
 * and share the account with them.
 */
final class FindOrCreateGoogleUser
{
    public function __invoke(string $googleId, ?string $email, bool $emailVerified, ?string $name): User
    {
        $linked = User::query()->where('google_id', $googleId)->first();
        if ($linked !== null) {
            return $linked;
        }

        if (blank($email) || ! $emailVerified) {
            throw new GoogleSignInException('Tài khoản Google này chưa xác minh email nên không dùng để đăng nhập được.');
        }

        return DB::transaction(function () use ($googleId, $email, $name): User {
            $user = User::query()->where('email', $email)->lockForUpdate()->first();

            if ($user === null) {
                return $this->register($googleId, $email, $name);
            }
            if (! $user->hasVerifiedEmail()) {
                throw new GoogleSignInException('Email này đã đăng ký nhưng chưa xác minh. Hãy đăng nhập bằng mật khẩu và xác minh email trước.');
            }
            if ($user->google_id !== null) {
                throw new GoogleSignInException('Email này đã liên kết với một tài khoản Google khác.');
            }

            $user->forceFill(['google_id' => $googleId])->save();

            return $user;
        });
    }

    private function register(string $googleId, string $email, ?string $name): User
    {
        $user = new User;
        $user->forceFill([
            'name' => Str::limit(filled($name) ? (string) $name : Str::before($email, '@'), 255, ''),
            'email' => $email,
            'email_verified_at' => now(),
            // Unknown to everyone; "forgot password" lets the user choose one later.
            'password' => Str::random(64),
            'google_id' => $googleId,
        ])->save();

        // Self-registration always yields a student; higher roles are granted by an admin.
        $user->assignRole(Role::Student->value);
        event(new Registered($user));

        return $user;
    }
}
