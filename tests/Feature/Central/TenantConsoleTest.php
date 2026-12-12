<?php

use SaasCore\Enums\AuditEvent;
use SaasCore\Enums\SubscriptionChangeStatus;
use SaasCore\Models\AuditLog;
use SaasCore\Models\CentralUser;
use SaasCore\Models\Plan;
use SaasCore\Models\SubscriptionChange;
use SaasCore\Models\Tenant;

beforeEach(function () {
    seedSupport();
});

afterEach(function () {
    tenancy()->end();
});

test('staff edit the company data of a tenant and the change is audited', function () {
    [$tenant] = supportTenant('starter');
    $staff = supportStaff();

    $this->actingAs($staff, 'central')
        ->get(route('central.tenants.edit', $tenant))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Central/Tenants/Edit'));

    $this->actingAs($staff, 'central')
        ->patch(route('central.tenants.update', $tenant), [
            'company_name' => 'Acme Corp',
            'legal_name' => 'Acme Corporación S.A.',
            'tax_identifier' => '1790012345001',
            'country_code' => 'ec',
            'timezone' => 'America/Guayaquil',
            'primary_contact_name' => 'Ana',
            'primary_contact_email' => 'ANA@ACME.TEST',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('central.tenants.show', $tenant));

    $tenant->refresh();
    $entry = AuditLog::query()->where('event', AuditEvent::TenantUpdated()->value)->sole();

    expect($tenant->company_name)->toBe('Acme Corp')
        ->and($tenant->country_code)->toBe('EC')
        ->and($tenant->primary_contact_email)->toBe('ana@acme.test')
        ->and($entry->properties['changes']['company_name'])->toBe(['from' => 'Acme S.A.', 'to' => 'Acme Corp']);

    $tenant->delete();
});

test('deleting a tenant requires its id typed back and the delete permission', function () {
    [$tenant] = supportTenant('starter');

    $this->actingAs(supportStaff('billing'), 'central')
        ->delete(route('central.tenants.destroy', $tenant), ['confirmation' => $tenant->id])
        ->assertForbidden();

    $admin = supportStaff();

    $this->actingAs($admin, 'central')
        ->delete(route('central.tenants.destroy', $tenant), ['confirmation' => 'otro'])
        ->assertSessionHasErrors('confirmation');

    expect(Tenant::find($tenant->id))->not->toBeNull();

    $this->actingAs($admin, 'central')
        ->delete(route('central.tenants.destroy', $tenant), ['confirmation' => $tenant->id])
        ->assertRedirect(route('central.tenants.index'));

    $entry = AuditLog::query()->where('event', AuditEvent::TenantDeleted()->value)->sole();

    expect(Tenant::find($tenant->id))->toBeNull()
        ->and($entry->tenant_id)->toBe($tenant->id)
        ->and($entry->actor_id)->toBe($admin->id);
});

test('a more expensive plan is applied now and a cheaper one is scheduled and can be cancelled', function () {
    [$tenant] = supportTenant('starter');
    $staff = supportStaff('billing');
    $pro = Plan::where('slug', 'pro')->sole();
    $starter = Plan::where('slug', 'starter')->sole();

    $this->actingAs($staff, 'central')
        ->post(route('central.tenants.subscription.plan', $tenant), ['plan_id' => $pro->id])
        ->assertSessionHasNoErrors();

    expect($tenant->subscription()->sole()->plan_id)->toBe($pro->id);

    $this->actingAs($staff, 'central')
        ->post(route('central.tenants.subscription.plan', $tenant), ['plan_id' => $starter->id])
        ->assertSessionHasNoErrors();

    $change = SubscriptionChange::query()->where('status', SubscriptionChangeStatus::Pending()->value)->sole();

    expect($tenant->subscription()->sole()->plan_id)->toBe($pro->id)
        ->and($change->to_plan_id)->toBe($starter->id);

    $this->actingAs($staff, 'central')
        ->post(route('central.tenants.subscription.plan', $tenant), ['plan_id' => $starter->id])
        ->assertSessionHasErrors('plan_id');

    $this->actingAs($staff, 'central')
        ->delete(route('central.tenants.subscription.changes.cancel', [$tenant, $change]))
        ->assertSessionHasNoErrors();

    expect($change->refresh()->status->equals(SubscriptionChangeStatus::Cancelled()))->toBeTrue()
        ->and(AuditLog::query()->where('tenant_id', $tenant->id)->pluck('event')->map->value->all())
        ->toContain(AuditEvent::PlanChangeRequested()->value, AuditEvent::PlanChangeCancelled()->value);

    $tenant->delete();
});

test('the subscription and activity tabs follow their permissions', function () {
    [$tenant] = supportTenant('starter');

    $this->actingAs(supportStaff('billing'), 'central')
        ->get(route('central.tenants.subscription.show', $tenant))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Central/Tenants/Subscription')
            ->where('subscription.plan_name', 'Starter')
            ->where('availableAddons.0.name', 'Inventory')
            ->where('plans.0.name', 'Pro')
            ->where('plans.0.type', 'Upgrade'));

    $viewer = CentralUser::factory()->create();
    $viewer->givePermissionTo('central.tenants.view');

    $this->actingAs($viewer, 'central')
        ->get(route('central.tenants.activity', $tenant))
        ->assertForbidden();

    $viewer->givePermissionTo('central.audit.view');

    $this->actingAs($viewer, 'central')
        ->get(route('central.tenants.activity', $tenant))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Central/Tenants/Activity'));

    $tenant->delete();
});
