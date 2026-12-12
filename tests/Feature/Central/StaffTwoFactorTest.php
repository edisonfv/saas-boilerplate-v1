<?php

use PragmaRX\Google2FA\Google2FA;
use SaasCore\Database\Seeders\CentralAclSeeder;
use SaasCore\Enums\AuditEvent;
use SaasCore\Models\AuditLog;
use SaasCore\Models\CentralUser;

const StaffTwoFactorSecret = 'JBSWY3DPEHPK3PXP';

beforeEach(function () {
    $this->seed(CentralAclSeeder::class);
});

function twoFactorStaff(): CentralUser
{
    $staff = CentralUser::factory()->create(['password' => 'password']);
    $staff->forceFill([
        'two_factor_secret' => encrypt(StaffTwoFactorSecret),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-one', 'recovery-two'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    return $staff;
}

test('staff without two-factor authentication log in with the password alone, and the login is audited', function () {
    $staff = CentralUser::factory()->create(['password' => 'password']);

    $this->post(route('central.login'), ['email' => $staff->email, 'password' => 'password'])
        ->assertRedirect(route('central.dashboard'));

    $this->assertAuthenticatedAs($staff, 'central');

    $login = AuditLog::query()->where('event', AuditEvent::StaffLoggedIn()->value)->sole();
    expect($login->actor_id)->toBe($staff->id)
        ->and($login->properties['two_factor'])->toBeFalse();
});

test('staff with two-factor authentication must pass the challenge after the password', function () {
    $staff = twoFactorStaff();

    $this->post(route('central.login'), ['email' => $staff->email, 'password' => 'password'])
        ->assertRedirect(route('central.two-factor.login'));

    $this->assertGuest('central');

    $this->post(route('central.two-factor.login.store'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->assertGuest('central');

    $this->post(route('central.two-factor.login.store'), ['code' => app(Google2FA::class)->getCurrentOtp(StaffTwoFactorSecret)])
        ->assertRedirect(route('central.dashboard'));

    $this->assertAuthenticatedAs($staff, 'central');
    expect(AuditLog::query()->where('event', AuditEvent::StaffLoggedIn()->value)->sole()->properties['two_factor'])->toBeTrue();
});

test('a recovery code works once in place of the app code', function () {
    $staff = twoFactorStaff();

    $this->post(route('central.login'), ['email' => $staff->email, 'password' => 'password']);
    $this->post(route('central.two-factor.login.store'), ['recovery_code' => 'recovery-one'])
        ->assertRedirect(route('central.dashboard'));

    $this->assertAuthenticatedAs($staff, 'central');
    expect($staff->fresh()->recoveryCodes())->not->toContain('recovery-one');
});

test('the challenge page needs a pending login', function () {
    $this->get(route('central.two-factor.login'))->assertRedirect(route('central.login'));
});

test('staff enable, confirm and disable two-factor authentication, each change audited', function () {
    $staff = CentralUser::factory()->create();

    $this->actingAs($staff, 'central')->withSession(['auth.password_confirmed_at' => time()]);

    $this->post(route('central.two-factor.enable'))->assertRedirect();

    $secret = decrypt($staff->fresh()->two_factor_secret);

    $this->get(route('central.security.edit'))
        ->assertInertia(fn ($page) => $page
            ->component('Central/Profile/Security')
            ->where('twoFactor.pending', true)
            ->where('twoFactor.setupKey', $secret));

    $this->post(route('central.two-factor.confirm'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->post(route('central.two-factor.confirm'), ['code' => app(Google2FA::class)->getCurrentOtp($secret)])
        ->assertSessionHas('status', 'two-factor-enabled');

    expect($staff->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();

    $this->delete(route('central.two-factor.disable'))->assertSessionHas('status', 'two-factor-disabled');

    expect($staff->fresh()->hasEnabledTwoFactorAuthentication())->toBeFalse()
        ->and(AuditLog::query()->where('event', AuditEvent::StaffTwoFactorEnabled()->value)->count())->toBe(1)
        ->and(AuditLog::query()->where('event', AuditEvent::StaffTwoFactorDisabled()->value)->count())->toBe(1);
});

test('the security settings ask for the password first', function () {
    $this->actingAs(CentralUser::factory()->create(), 'central')
        ->get(route('central.security.edit'))
        ->assertRedirect(route('central.password.confirm'));
});
