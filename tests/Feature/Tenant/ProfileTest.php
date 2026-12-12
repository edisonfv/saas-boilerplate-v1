<?php

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use SaasCore\Models\Tenant;
use SaasCore\Models\User;

afterEach(function () {
    tenancy()->end();
});

/**
 * @return array{0: Tenant, 1: string, 2: User}
 */
function profileTenantUser(): array
{
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $domain = $tenant->id.'.tenant-profile.local';
    $tenant->createDomain($domain);

    $user = $tenant->run(fn () => User::factory()->create(['name' => 'Ana', 'password' => 'password']));

    return [$tenant, $domain, $user];
}

test('a tenant user sees their own profile', function () {
    [$tenant, $domain, $user] = profileTenantUser();

    $this->actingAs($user, 'web')
        ->get("http://{$domain}/settings/profile")
        ->assertInertia(fn ($page) => $page
            ->component('General/Settings/Profile')
            ->where('profile.name', 'Ana')
            ->where('profile.email', $user->email)
            ->where('profile.two_factor_enabled', false));

    $tenant->delete();
});

test('changing only the name keeps the email verified', function () {
    [$tenant, $domain, $user] = profileTenantUser();

    $this->actingAs($user, 'web')
        ->patch("http://{$domain}/settings/profile", ['name' => 'Ana María', 'email' => $user->email])
        ->assertSessionHas('status', 'profile-updated');

    $fresh = $tenant->run(fn () => $user->fresh());
    expect($fresh->name)->toBe('Ana María')->and($fresh->hasVerifiedEmail())->toBeTrue();

    $tenant->delete();
});

test('a new email must be verified again', function () {
    Notification::fake();
    [$tenant, $domain, $user] = profileTenantUser();

    $this->actingAs($user, 'web')
        ->patch("http://{$domain}/settings/profile", ['name' => 'Ana', 'email' => 'ana.nueva@example.test'])
        ->assertRedirect("http://{$domain}/verify-email");

    $fresh = $tenant->run(fn () => $user->fresh());
    expect($fresh->email)->toBe('ana.nueva@example.test')->and($fresh->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($fresh, VerifyEmail::class);

    $tenant->delete();
});

test('the email must be unique in the workspace', function () {
    [$tenant, $domain, $user] = profileTenantUser();
    $other = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')
        ->patch("http://{$domain}/settings/profile", ['name' => 'Ana', 'email' => $other->email])
        ->assertSessionHasErrors('email');

    $tenant->delete();
});

test('the password changes only with the current one', function () {
    [$tenant, $domain, $user] = profileTenantUser();

    $this->actingAs($user, 'web')
        ->put("http://{$domain}/settings/password", [
            'current_password' => 'wrong',
            'password' => 'Brand-new-pass-1!',
            'password_confirmation' => 'Brand-new-pass-1!',
        ])
        ->assertSessionHasErrors('current_password');

    $this->actingAs($user, 'web')
        ->put("http://{$domain}/settings/password", [
            'current_password' => 'password',
            'password' => 'Brand-new-pass-1!',
            'password_confirmation' => 'Brand-new-pass-1!',
        ])
        ->assertSessionHas('status', 'password-updated');

    expect(Hash::check('Brand-new-pass-1!', $tenant->run(fn () => $user->fresh()->password)))->toBeTrue();

    $tenant->delete();
});
