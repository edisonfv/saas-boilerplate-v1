<?php

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use SaasCore\Models\Role;
use SaasCore\Models\User;
use SaasCore\Notifications\TenantUserInvited;
use SaasCore\Services\TenantUserInvitations;

beforeEach(function () {
    seedSupport();
    Notification::fake();
});

afterEach(function () {
    tenancy()->end();
});

test('a tenant owner invites a user, who gets an email with a tenant-domain link', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $memberRoleId = $tenant->run(fn () => Role::where('name', 'member')->value('id'));

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/users", [
            'name' => 'Lucía Torres',
            'email' => 'lucia@example.test',
            'roles' => [$memberRoleId],
        ])
        ->assertRedirect("http://{$domain}/users");

    $invited = $tenant->run(fn () => User::where('email', 'lucia@example.test')->sole());

    expect($invited->email_verified_at)->toBeNull()
        ->and($tenant->run(fn () => $invited->hasRole('member')))->toBeTrue();

    Notification::assertSentTo($invited, TenantUserInvited::class, function (TenantUserInvited $notification) use ($domain) {
        return str_starts_with($notification->link, "http://{$domain}/invitation/")
            && $notification->workspaceName === 'Acme S.A.';
    });

    $tenant->delete();
});

test('the invitee sets a password, gets verified and lands logged in', function () {
    [$tenant, $domain] = supportTenant();
    $invited = $tenant->run(fn () => User::factory()->unverified()->create());
    $token = $tenant->run(fn () => Password::broker(TenantUserInvitations::Broker)->createToken($invited));

    $this->get("http://{$domain}/invitation/{$token}?email={$invited->email}")
        ->assertInertia(fn ($page) => $page->component('General/Auth/AcceptInvitation')->where('email', $invited->email));

    $this->post("http://{$domain}/invitation", [
        'token' => $token,
        'email' => $invited->email,
        'password' => 'Invited-password-123!',
        'password_confirmation' => 'Invited-password-123!',
    ])->assertRedirect("http://{$domain}/dashboard");

    $this->assertAuthenticatedAs($invited, 'web');
    expect($tenant->run(fn () => $invited->fresh()->hasVerifiedEmail()))->toBeTrue();

    $tenant->delete();
});

test('an invalid invitation token is rejected', function () {
    [$tenant, $domain] = supportTenant();
    $invited = $tenant->run(fn () => User::factory()->unverified()->create());

    $this->post("http://{$domain}/invitation", [
        'token' => 'not-a-token',
        'email' => $invited->email,
        'password' => 'Invited-password-123!',
        'password_confirmation' => 'Invited-password-123!',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('web');

    $tenant->delete();
});

test('the plan user limit stops new invitations', function () {
    [$tenant, $domain] = supportTenant('starter');
    $owner = supportTenantUser($tenant);
    $tenant->run(fn () => User::factory()->count(4)->create());

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/users", ['name' => 'Uno Más', 'email' => 'extra@example.test'])
        ->assertSessionHasErrors('email');

    expect($tenant->run(fn () => User::count()))->toBe(5);
    Notification::assertNothingSent();

    $tenant->delete();
});

test('users without the create permission cannot invite', function () {
    [$tenant, $domain] = supportTenant();
    $member = supportTenantUser($tenant, role: null);

    $this->actingAs($member, 'web')
        ->post("http://{$domain}/users", ['name' => 'X', 'email' => 'x@example.test'])
        ->assertForbidden();

    $tenant->delete();
});

test('a pending invitation can be resent, an accepted one cannot', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $pending = $tenant->run(fn () => User::factory()->unverified()->create());
    $accepted = $tenant->run(fn () => User::factory()->create());

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/users/{$pending->id}/invitation")
        ->assertSessionHas('status', 'invitation-resent');

    Notification::assertSentTo($pending, TenantUserInvited::class);

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/users/{$accepted->id}/invitation")
        ->assertForbidden();

    $tenant->delete();
});

test('an owner can delete another user but not themselves', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $member = supportTenantUser($tenant, role: null);

    $this->actingAs($owner, 'web')
        ->delete("http://{$domain}/users/{$member->id}")
        ->assertRedirect("http://{$domain}/users");

    expect($tenant->run(fn () => User::whereKey($member->id)->exists()))->toBeFalse();

    $this->actingAs($owner, 'web')
        ->delete("http://{$domain}/users/{$owner->id}")
        ->assertForbidden();

    $tenant->delete();
});

test('the last owner cannot be deleted', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $admin = supportTenantUser($tenant, role: null, permissions: ['tenant.users.view', 'tenant.users.delete']);

    $this->actingAs($admin, 'web')
        ->delete("http://{$domain}/users/{$owner->id}")
        ->assertForbidden();

    expect($tenant->run(fn () => User::whereKey($owner->id)->exists()))->toBeTrue();

    $tenant->delete();
});

test('the directory flags pending invitations and the plan seats', function () {
    [$tenant, $domain] = supportTenant('starter');
    $owner = supportTenantUser($tenant);
    $tenant->run(fn () => User::factory()->unverified()->create(['name' => 'Zoe Pendiente']));

    $this->actingAs($owner, 'web')
        ->get("http://{$domain}/users")
        ->assertInertia(fn ($page) => $page
            ->where('can.create', true)
            ->where('can.delete', true)
            ->where('seats.limit', 5)
            ->where('users.data.1.name', 'Zoe Pendiente')
            ->where('users.data.1.invitation_pending', true));

    $tenant->delete();
});
