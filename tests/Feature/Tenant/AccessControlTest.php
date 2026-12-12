<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use SaasCore\Models\User;

/*
 * Tenant access control: login lockout and MFA policy (27001 A.8.5),
 * temporary access for external users (27001 A.5.18) and security headers
 * (27001 A.8.24, A.8.26).
 */

beforeEach(fn () => seedSupport());

afterEach(function () {
    tenancy()->end();
    Carbon::setTestNow();
});

test('five failed logins lock the account for fifteen minutes', function () {
    [$tenant, $domain] = supportTenant();
    $user = $tenant->run(fn () => User::factory()->create(['password' => Hash::make('secreto-123')]));

    foreach (range(1, 5) as $attempt) {
        $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
    }

    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'secreto-123'])
        ->assertSessionHasErrors('email');
    $this->assertGuest('web');

    $this->travel(14)->minutes();
    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'secreto-123'])
        ->assertSessionHasErrors('email');

    $this->travel(2)->minutes();
    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'secreto-123'])
        ->assertRedirect();
    $this->assertAuthenticated('web');

    $tenant->delete();
});

test('an expired account cannot log in', function () {
    [$tenant, $domain] = supportTenant();
    $user = $tenant->run(fn () => User::factory()->create([
        'password' => Hash::make('secreto-123'),
        'expires_at' => now()->subMinute(),
    ]));

    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'secreto-123'])
        ->assertSessionHasErrors(['email' => trans('auth.expired')]);
    $this->assertGuest('web');

    $tenant->delete();
});

test('a temporary session ends by itself when the access date passes', function () {
    [$tenant, $domain] = supportTenant();
    $user = supportTenantUser($tenant, null);
    $tenant->run(fn () => $user->forceFill(['expires_at' => now()->addDay()->endOfDay()])->save());

    $user = $tenant->run(fn () => $user->fresh());
    $this->actingAs($user, 'web')->get("http://{$domain}/dashboard")->assertOk();

    $this->travel(3)->days();

    $this->actingAs($user, 'web')->get("http://{$domain}/dashboard")
        ->assertRedirect(route('tenant.login'));
    $this->assertGuest('web');

    $tenant->delete();
});

test('the administrator sets a temporary access date when editing a user', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $member = supportTenantUser($tenant, null);

    $this->actingAs($owner, 'web')->patch("http://{$domain}/users/{$member->id}", [
        'roles' => [],
        'expires_at' => now()->addDays(10)->toDateString(),
    ])->assertRedirect("http://{$domain}/users");

    $tenant->run(function () use ($member) {
        expect($member->fresh()->expires_at->toDateString())->toBe(now()->addDays(10)->toDateString());
    });

    $this->actingAs($owner, 'web')->patch("http://{$domain}/users/{$member->id}", [
        'roles' => [],
        'expires_at' => now()->subDay()->toDateString(),
    ])->assertSessionHasErrors('expires_at');

    $tenant->delete();
});

test('when MFA is required, users without it are sent to enable it', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $member = supportTenantUser($tenant, null);

    $this->actingAs($member, 'web')->get("http://{$domain}/dashboard")->assertOk();

    $this->actingAs($owner, 'web')
        ->patch("http://{$domain}/settings/security-policy", ['mfa_required' => true])
        ->assertSessionHas('status', 'security-policy-updated');

    expect($tenant->fresh()->requiresTwoFactor())->toBeTrue();

    $this->actingAs($member, 'web')->get("http://{$domain}/dashboard")
        ->assertRedirect(route('tenant.security.edit'));

    $tenant->run(fn () => $member->forceFill([
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['a'])),
        'two_factor_confirmed_at' => now(),
    ])->save());

    $this->actingAs($tenant->run(fn () => $member->fresh()), 'web')->get("http://{$domain}/dashboard")->assertOk();

    $tenant->delete();
});

test('only users with the security-policy permission may change it', function () {
    [$tenant, $domain] = supportTenant();
    $member = supportTenantUser($tenant, null, ['tenant.users.view']);

    $this->actingAs($member, 'web')
        ->patch("http://{$domain}/settings/security-policy", ['mfa_required' => true])
        ->assertForbidden();

    expect($tenant->fresh()->requiresTwoFactor())->toBeFalse();

    $tenant->delete();
});

test('every web response carries the baseline security headers', function () {
    $this->get('http://localhost/')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});
