<?php

use Illuminate\Support\Carbon;
use SaasCore\Models\CentralUser;
use Stancl\Tenancy\Database\Models\ImpersonationToken;

beforeEach(function () {
    seedSupport();
});

afterEach(function () {
    tenancy()->end();
});

function impersonatingStaff(): CentralUser
{
    $staff = CentralUser::factory()->create(['name' => 'Ana Soporte']);
    $staff->givePermissionTo(['central.tenants.view', 'central.tenants.impersonate']);

    return $staff;
}

test('staff without the impersonate permission cannot impersonate', function () {
    [$tenant] = supportTenant();
    supportTenantUser($tenant);

    $staff = CentralUser::factory()->create();
    $staff->givePermissionTo('central.tenants.view');

    $this->actingAs($staff, 'central')
        ->post(route('central.tenants.impersonate', $tenant))
        ->assertForbidden();

    expect(ImpersonationToken::count())->toBe(0);

    $tenant->delete();
});

test('the tenant page lists the users staff can impersonate, owners first', function () {
    [$tenant] = supportTenant();
    supportTenantUser($tenant, role: null);
    $owner = supportTenantUser($tenant);

    $this->actingAs(impersonatingStaff(), 'central')
        ->get(route('central.tenants.show', $tenant))
        ->assertInertia(fn ($page) => $page
            ->where('can.impersonate', true)
            ->has('impersonableUsers', 2)
            ->where('impersonableUsers.0.id', $owner->id)
            ->where('impersonableUsers.0.is_owner', true));

    $tenant->delete();
});

test('staff impersonate the tenant owner by default and land logged in on the tenant dashboard', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);

    $response = $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant));

    $token = ImpersonationToken::sole();

    expect($token->user_id)->toBe($owner->id)
        ->and($token->getAttribute('impersonator_name'))->toBe('Ana Soporte');

    $response->assertRedirect("http://{$domain}/impersonate/{$token->token}");

    $this->get("http://{$domain}/impersonate/{$token->token}")
        ->assertRedirect("http://{$domain}/dashboard")
        ->assertSessionHas('impersonator.name', 'Ana Soporte');

    $this->assertAuthenticatedAs($owner, 'web');
    expect(ImpersonationToken::count())->toBe(0);

    $tenant->delete();
});

test('staff can pick which tenant user to impersonate', function () {
    [$tenant] = supportTenant();
    supportTenantUser($tenant);
    $member = supportTenantUser($tenant, role: null);

    $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant), ['user_id' => $member->id]);

    expect(ImpersonationToken::sole()->user_id)->toBe($member->id);

    $tenant->delete();
});

test('an unknown tenant user cannot be impersonated', function () {
    [$tenant] = supportTenant();

    $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant), ['user_id' => fake()->uuid()])
        ->assertSessionHasErrors('user_id');

    expect(ImpersonationToken::count())->toBe(0);

    $tenant->delete();
});

test('an expired token is rejected', function () {
    [$tenant, $domain] = supportTenant();
    supportTenantUser($tenant);

    $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant));

    $token = ImpersonationToken::sole();

    Carbon::setTestNow(now()->addMinutes(2));

    $this->get("http://{$domain}/impersonate/{$token->token}")->assertForbidden();
    $this->assertGuest('web');

    $tenant->delete();
});

test('a token issued for another tenant is rejected', function () {
    [$tenant] = supportTenant();
    [$otherTenant, $otherDomain] = supportTenant();
    supportTenantUser($tenant);

    $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant));

    $token = ImpersonationToken::sole();

    $this->get("http://{$otherDomain}/impersonate/{$token->token}")->assertForbidden();
    $this->assertGuest('web');

    $tenant->delete();
    $otherTenant->delete();
});

test('leaving the impersonation logs out of the tenant and returns to the central tenant page', function () {
    [$tenant, $domain] = supportTenant();
    supportTenantUser($tenant);
    $centralTenantUrl = route('central.tenants.show', $tenant);

    $this->actingAs(impersonatingStaff(), 'central')
        ->post(route('central.tenants.impersonate', $tenant));

    $token = ImpersonationToken::sole();
    $this->get("http://{$domain}/impersonate/{$token->token}");

    $this->get("http://{$domain}/dashboard")
        ->assertInertia(fn ($page) => $page->where('impersonation.by', 'Ana Soporte'));

    $this->post("http://{$domain}/impersonate/leave")
        ->assertRedirect($centralTenantUrl);

    $this->assertGuest('web');

    $tenant->delete();
});

test('leave is forbidden for a regular tenant session', function () {
    [$tenant, $domain] = supportTenant();
    $user = supportTenantUser($tenant);

    $this->actingAs($user, 'web')
        ->post("http://{$domain}/impersonate/leave")
        ->assertForbidden();

    $tenant->delete();
});
