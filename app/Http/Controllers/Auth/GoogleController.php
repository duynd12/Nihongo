<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Domain\Identity\Actions\FindOrCreateGoogleUser;
use App\Domain\Identity\Actions\GoogleSignInException;
use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Events\TwoFactorAuthenticationChallenged;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirect;

/** Sign in or register with Google (OAuth 2, state checked by Socialite). */
final class GoogleController extends Controller
{
    public static function configured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function redirect(): SymfonyRedirect
    {
        return self::configured()
            ? Socialite::driver('google')->redirect()
            : $this->failed('Đăng nhập bằng Google chưa được cấu hình.');
    }

    public function callback(Request $request, FindOrCreateGoogleUser $findOrCreate): RedirectResponse
    {
        if (! self::configured()) {
            return $this->failed('Đăng nhập bằng Google chưa được cấu hình.');
        }
        if (! $request->filled('code')) {
            return $this->failed('Bạn đã huỷ đăng nhập bằng Google.');
        }

        try {
            /** @var GoogleUser $google */
            $google = Socialite::driver('google')->user();
            $user = $findOrCreate(
                (string) $google->getId(),
                $google->getEmail(),
                filter_var($google->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOL),
                $google->getName(),
            );
        } catch (InvalidStateException|GuzzleException $e) {
            report($e);

            return $this->failed('Không đăng nhập được bằng Google. Vui lòng thử lại.');
        } catch (GoogleSignInException $e) {
            return $this->failed($e->getMessage());
        }

        // Google replaces the password only: accounts with 2FA still pass Fortify's challenge.
        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put(['login.id' => $user->getKey(), 'login.remember' => false]);
            TwoFactorAuthenticationChallenged::dispatch($user);

            return to_route('two-factor.login');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended((string) config('fortify.home'));
    }

    private function failed(string $message): RedirectResponse
    {
        return to_route('login')->withErrors(['google' => $message]);
    }
}
