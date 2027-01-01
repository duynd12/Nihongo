<?php

use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;

beforeEach(function () {
    config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
});

function googleReturns(string $id = 'g-1', string $email = 'hoc@example.test', bool $verified = true): void
{
    $raw = ['sub' => $id, 'email' => $email, 'name' => 'Học Viên', 'email_verified' => $verified];
    $user = (new GoogleUser)->setRaw($raw)->map(['id' => $id, 'name' => 'Học Viên', 'email' => $email]);
    Socialite::shouldReceive('driver->user')->andReturn($user);
}

function googleCallback()
{
    return test()->get(route('google.callback', ['code' => 'x', 'state' => 'y']));
}

it('sends the browser to Google with our callback and a state', function () {
    $location = $this->get(route('google.redirect'))->assertRedirect()->headers->get('Location');

    expect($location)->toStartWith('https://accounts.google.com/')
        ->toContain(urlencode(route('google.callback')))
        ->toContain('state=');
});

it('registers a new learner with a verified email', function () {
    googleReturns();
    googleCallback()->assertRedirect('/dashboard');

    $user = User::sole();
    $this->assertAuthenticatedAs($user);
    expect($user->google_id)->toBe('g-1')
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->getRoleNames()->all())->toBe([Role::Student->value]);
});

it('signs in a linked account even after its email changed', function () {
    $user = User::factory()->create(['email' => 'moi@example.test']);
    $user->forceFill(['google_id' => 'g-1'])->save();

    googleReturns();
    googleCallback();

    $this->assertAuthenticatedAs($user);
    expect(User::count())->toBe(1);
});

it('links an existing account with the same verified email and keeps its role', function () {
    $user = User::factory()->create(['email' => 'hoc@example.test'])->assignRole(Role::Editor->value);

    googleReturns();
    googleCallback();

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->google_id)->toBe('g-1')
        ->and($user->fresh()->getRoleNames()->all())->toBe([Role::Editor->value]);
});

it('refuses unverified emails on either side', function (bool $googleVerified, bool $localVerified) {
    $user = User::factory()->create(['email' => 'hoc@example.test', 'email_verified_at' => $localVerified ? now() : null]);

    googleReturns(verified: $googleVerified);
    googleCallback()->assertRedirect(route('login'))->assertSessionHasErrors('google');

    $this->assertGuest();
    expect($user->fresh()->google_id)->toBeNull();
})->with(['google unverified' => [false, true], 'local unverified' => [true, false]]);

it('refuses an email already linked to another Google account', function () {
    User::factory()->create(['email' => 'hoc@example.test'])->forceFill(['google_id' => 'g-other'])->save();

    googleReturns();
    googleCallback()->assertSessionHasErrors('google');
    $this->assertGuest();
});

it('still asks for the second factor', function () {
    $user = User::factory()->withTwoFactor()->create(['email' => 'hoc@example.test']);

    googleReturns();
    googleCallback()->assertRedirect(route('two-factor.login'))->assertSessionHas('login.id', $user->id);
    $this->assertGuest();
});

it('returns to the login page when cancelled or when the state is wrong', function () {
    $this->get(route('google.callback', ['error' => 'access_denied']))->assertRedirect(route('login'))->assertSessionHasErrors('google');

    Socialite::shouldReceive('driver->user')->andThrow(new InvalidStateException);
    googleCallback()->assertRedirect(route('login'))->assertSessionHasErrors('google');
    $this->assertGuest();
});

it('hides the button and refuses to redirect when no keys are set', function () {
    config(['services.google.client_id' => null]);

    $this->get(route('login'))->assertInertia(fn ($page) => $page->where('canUseGoogle', false));
    $this->get(route('google.redirect'))->assertRedirect(route('login'))->assertSessionHasErrors('google');
});
