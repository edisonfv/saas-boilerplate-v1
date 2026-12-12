<?php

use SaasCore\Enums\AuditEvent;
use SaasCore\Models\AuditLog;
use SaasCore\Models\CentralUser;
use SaasCore\Models\Permission;
use SaasCore\Models\Role;
use Stancl\Tenancy\Database\Models\ImpersonationToken;

beforeEach(function () {
    seedSupport();
});

afterEach(function () {
    tenancy()->end();
});

test('only staff with the audit permission can read the audit trail', function () {
    $this->actingAs(CentralUser::factory()->create(), 'central')
        ->get(route('central.audit.index'))
        ->assertForbidden();

    $auditor = CentralUser::factory()->create();
    $auditor->givePermissionTo('central.audit.view');

    $this->actingAs($auditor, 'central')
        ->get(route('central.audit.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Central/Audit/Index'));
});

test('impersonating a tenant user is recorded when it starts and when it ends', function () {
    [$tenant, $domain] = supportTenant();
    $owner = supportTenantUser($tenant);
    $staff = CentralUser::factory()->create(['name' => 'Ana Soporte']);
    $staff->givePermissionTo(['central.tenants.view', 'central.tenants.impersonate']);

    $this->actingAs($staff, 'central')->post(route('central.tenants.impersonate', $tenant));
    $this->get("http://{$domain}/impersonate/".ImpersonationToken::sole()->token);
    $this->post("http://{$domain}/impersonate/leave");

    $started = AuditLog::query()->where('event', AuditEvent::ImpersonationStarted()->value)->sole();
    $ended = AuditLog::query()->where('event', AuditEvent::ImpersonationEnded()->value)->sole();

    expect($started->actor_type)->toBe('central_user')
        ->and($started->actor_id)->toBe($staff->id)
        ->and($started->actor_name)->toBe('Ana Soporte')
        ->and($started->tenant_id)->toBe($tenant->id)
        ->and($started->properties['user_id'])->toBe($owner->id)
        ->and($ended->actor_id)->toBe($staff->id)
        ->and($ended->tenant_id)->toBe($tenant->id)
        ->and($ended->properties['user_id'])->toBe($owner->id);

    $tenant->delete();
});

test('changes to a role record the permissions granted and revoked', function () {
    $admin = supportStaff();
    $view = Permission::query()->where('guard_name', 'central')->where('name', 'central.plans.view')->sole();
    $create = Permission::query()->where('guard_name', 'central')->where('name', 'central.plans.create')->sole();

    $this->actingAs($admin, 'central')->post(route('central.roles.store'), [
        'name' => 'catalog',
        'permissions' => [$view->id],
    ]);

    $role = Role::query()->where('name', 'catalog')->sole();

    $this->actingAs($admin, 'central')->patch(route('central.roles.update', $role), [
        'name' => 'catalog',
        'permissions' => [$create->id],
    ]);

    $updated = AuditLog::query()->where('event', AuditEvent::RoleUpdated()->value)->sole();

    expect(AuditLog::query()->where('event', AuditEvent::RoleCreated()->value)->sole()->properties['permissions'])->toBe([$view->name])
        ->and($updated->subject_type)->toBe('role')
        ->and($updated->properties['granted'])->toBe([$create->name])
        ->and($updated->properties['revoked'])->toBe([$view->name]);
});

test('suspending a tenant is recorded and the trail can be filtered by tenant', function () {
    [$tenant] = supportTenant();
    [$otherTenant] = supportTenant();
    $admin = supportStaff();

    $this->actingAs($admin, 'central')->patch(route('central.tenants.toggle-status', $tenant));
    $this->actingAs($admin, 'central')->patch(route('central.tenants.toggle-status', $otherTenant));

    $this->actingAs($admin, 'central')
        ->get(route('central.audit.index', ['filter' => ['tenant' => $tenant->id]]))
        ->assertInertia(fn ($page) => $page
            ->has('entries.data', 1)
            ->where('entries.data.0.event', AuditEvent::TenantSuspended()->value)
            ->where('entries.data.0.tenant_id', $tenant->id)
            ->where('entries.data.0.actor_kind', 'Staff'));

    $tenant->delete();
    $otherTenant->delete();
});
