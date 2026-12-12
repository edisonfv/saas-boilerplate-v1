<?php

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use PragmaRX\Google2FA\Google2FA;
use SaasCore\Models\Tenant;
use SaasCore\Models\User;

afterEach(function () {
    tenancy()->end();
});

/**
 * @return array{0: Tenant, 1: string}
 */
function authFlowTenant(): array
{
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $domain = $tenant->id.'.tenant-auth-flow.local';
    $tenant->createDomain($domain);

    return [$tenant, $domain];
}

const TwoFactorSecret = 'JBSWY3DPEHPK3PXP';

function twoFactorUser(Tenant $tenant): User
{
    return $tenant->run(function (): User {
        $user = User::factory()->create(['password' => 'password']);
        $user->forceFill([
            'two_factor_secret' => encrypt(TwoFactorSecret),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-one', 'recovery-two'])),
            'two_factor_confirmed_at' => now(),
        ])->save();

        return $user;
    });
}

test('the reset link is sent with a tenant-domain URL, and unknown emails get the same answer', function () {
    Notification::fake();
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->create());

    $this->post("http://{$domain}/forgot-password", ['email' => $user->email])
        ->assertSessionHas('status', 'reset-link-sent');

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user, $domain) {
        return str_starts_with($notification->toMail($user)->actionUrl, "http://{$domain}/reset-password/");
    });

    $this->post("http://{$domain}/forgot-password", ['email' => 'nobody@example.test'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'reset-link-sent');

    $tenant->delete();
});

test('a tenant user can reset the password with a valid token', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->unverified()->create());
    $token = $tenant->run(fn () => Password::broker('users')->createToken($user));

    $this->post("http://{$domain}/reset-password", [
        'token' => $token,
        'email' => $user->email,
        'password' => 'New-password-123!',
        'password_confirmation' => 'New-password-123!',
    ])->assertRedirect("http://{$domain}/login");

    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'New-password-123!'])
        ->assertRedirect("http://{$domain}/dashboard");

    expect($tenant->run(fn () => $user->fresh()->hasVerifiedEmail()))->toBeTrue();

    $tenant->delete();
});

test('an unverified tenant user is sent to the verification notice', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->unverified()->create());

    $this->actingAs($user, 'web')
        ->get("http://{$domain}/dashboard")
        ->assertRedirect("http://{$domain}/verify-email");

    $this->actingAs($user, 'web')
        ->get("http://{$domain}/verify-email")
        ->assertInertia(fn ($page) => $page->component('General/Auth/VerifyEmail'));

    $tenant->delete();
});

test('a tenant user verifies the email with the emailed link', function () {
    Notification::fake();
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->unverified()->create());

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/email/verification-notification")
        ->assertSessionHas('status', 'verification-link-sent');

    $url = null;
    Notification::assertSentTo($user, VerifyEmail::class, function (VerifyEmail $notification) use ($user, &$url) {
        $url = $notification->toMail($user)->actionUrl;

        return true;
    });

    expect($url)->toStartWith("http://{$domain}/verify-email/");

    $this->actingAs($user, 'web')->get($url)->assertRedirect("http://{$domain}/dashboard");

    expect($tenant->run(fn () => $user->fresh()->hasVerifiedEmail()))->toBeTrue();

    $tenant->delete();
});

test('a user with two-factor authentication must pass the challenge after the password', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = twoFactorUser($tenant);

    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect("http://{$domain}/two-factor-challenge");

    $this->assertGuest('web');

    $this->post("http://{$domain}/two-factor-challenge", ['code' => '000000'])
        ->assertSessionHasErrors('code');
    $this->assertGuest('web');

    $code = app(Google2FA::class)->getCurrentOtp(TwoFactorSecret);

    $this->post("http://{$domain}/two-factor-challenge", ['code' => $code])
        ->assertRedirect("http://{$domain}/dashboard");

    $this->assertAuthenticatedAs($user, 'web');

    $tenant->delete();
});

test('a recovery code works once in place of the app code', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = twoFactorUser($tenant);

    $this->post("http://{$domain}/login", ['email' => $user->email, 'password' => 'password']);

    $this->post("http://{$domain}/two-factor-challenge", ['recovery_code' => 'recovery-one'])
        ->assertRedirect("http://{$domain}/dashboard");

    $this->assertAuthenticatedAs($user, 'web');

    $codes = $tenant->run(fn () => $user->fresh()->recoveryCodes());
    expect($codes)->not->toContain('recovery-one')->toContain('recovery-two')->toHaveCount(2);

    $tenant->delete();
});

test('the challenge page cannot be opened without a pending login', function () {
    [$tenant, $domain] = authFlowTenant();

    $this->get("http://{$domain}/two-factor-challenge")->assertRedirect("http://{$domain}/login");

    $tenant->delete();
});

test('the security page asks for the password first', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')
        ->get("http://{$domain}/settings/security")
        ->assertRedirect("http://{$domain}/confirm-password");

    $tenant->delete();
});

test('a tenant user can enable, confirm and disable two-factor authentication', function () {
    [$tenant, $domain] = authFlowTenant();
    $user = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($user, 'web')->withSession(['auth.password_confirmed_at' => time()]);

    $this->post("http://{$domain}/settings/two-factor")->assertRedirect();

    $this->get("http://{$domain}/settings/security")
        ->assertInertia(fn ($page) => $page
            ->component('General/Settings/Security')
            ->where('twoFactor.pending', true)
            ->where('twoFactor.enabled', false)
            ->whereType('twoFactor.qrCodeSvg', 'string'));

    $secret = $tenant->run(fn () => decrypt($user->fresh()->two_factor_secret));

    $this->post("http://{$domain}/settings/two-factor/confirm", ['code' => '000000'])
        ->assertSessionHasErrors('code');

    $this->post("http://{$domain}/settings/two-factor/confirm", ['code' => app(Google2FA::class)->getCurrentOtp($secret)])
        ->assertSessionHasNoErrors();

    expect($tenant->run(fn () => $user->fresh()->hasEnabledTwoFactorAuthentication()))->toBeTrue();

    $this->delete("http://{$domain}/settings/two-factor");

    expect($tenant->run(fn () => $user->fresh()->two_factor_secret))->toBeNull();

    $tenant->delete();
});
