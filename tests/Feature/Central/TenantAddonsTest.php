<?php

use Illuminate\Support\Carbon;
use SaasCore\Enums\AddonPurchaseStatus;
use SaasCore\Enums\AuditEvent;
use SaasCore\Enums\ModuleSource;
use SaasCore\Models\AddonPurchase;
use SaasCore\Models\AuditLog;
use SaasCore\Models\Module;
use SaasCore\Models\SubscriptionModule;
use SaasCore\Models\Tenant;
use SaasCore\Models\User;
use SaasCore\Services\TenantEntitlements;

beforeEach(function () {
    seedSupport();
});

afterEach(function () {
    tenancy()->end();
});

/**
 * Absolute URL on the central domain: after a request to a tenant domain,
 * route() would build URLs on that tenant's host.
 */
function centralUrl(string $name, mixed $parameters = []): string
{
    return rtrim((string) config('app.url'), '/').route($name, $parameters, false);
}

/**
 * @return array{0: Tenant, 1: string, 2: User, 3: Module}
 */
function addonTenant(): array
{
    [$tenant, $domain] = supportTenant('starter');

    return [$tenant, $domain, supportTenantUser($tenant), Module::where('slug', 'inventory')->sole()];
}

test('the tenant requests an add-on and it is granted once staff approve the payment', function () {
    [$tenant, $domain, $owner, $inventory] = addonTenant();

    $this->actingAs($owner, 'web')
        ->get("http://{$domain}/settings/billing")
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('General/Settings/Billing')
            ->where('availableAddons.0.id', $inventory->id)
            ->where('availableAddons.0.name', 'Inventory'));

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/settings/billing/addons", ['module_id' => $inventory->id])
        ->assertSessionHasNoErrors();

    tenancy()->end();

    $purchase = AddonPurchase::sole();
    expect($purchase->status->equals(AddonPurchaseStatus::Pending()))->toBeTrue()
        ->and((float) $purchase->unit_price)->toBe(15.0)
        ->and($purchase->requested_by_name)->toBe($owner->name)
        ->and(app(TenantEntitlements::class)->activeModules($tenant))->not->toContain('inventory');

    $staff = supportStaff('billing');

    $this->actingAs($staff, 'central')
        ->patch(centralUrl('central.tenants.addons.approve', [$tenant, $purchase]))
        ->assertSessionHasNoErrors();

    $addon = SubscriptionModule::query()->where('source', ModuleSource::Addon()->value)->sole();

    expect($purchase->refresh()->status->equals(AddonPurchaseStatus::Approved()))->toBeTrue()
        ->and($purchase->decided_by)->toBe($staff->id)
        ->and($purchase->subscription_module_id)->toBe($addon->id)
        ->and((float) $addon->unit_price)->toBe(15.0)
        ->and(app(TenantEntitlements::class)->activeModules($tenant))->toContain('inventory')
        ->and($tenant->run(fn () => $owner->fresh()->can('inventory.view')))->toBeTrue()
        ->and(AuditLog::query()->where('tenant_id', $tenant->id)->pluck('event')->map->value->all())
        ->toContain(AuditEvent::AddonRequested()->value, AuditEvent::AddonApproved()->value);

    $tenant->delete();
});

test('staff can reject a request with a note and the tenant can withdraw one', function () {
    [$tenant, $domain, $owner, $inventory] = addonTenant();
    $staff = supportStaff('billing');

    $this->actingAs($owner, 'web')->post("http://{$domain}/settings/billing/addons", ['module_id' => $inventory->id]);
    tenancy()->end();
    $purchase = AddonPurchase::sole();

    $this->actingAs($staff, 'central')
        ->patch(centralUrl('central.tenants.addons.reject', [$tenant, $purchase]), ['note' => 'Pago no recibido'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($purchase->refresh()->status->equals(AddonPurchaseStatus::Rejected()))->toBeTrue()
        ->and($purchase->note)->toBe('Pago no recibido')
        ->and(SubscriptionModule::query()->where('source', ModuleSource::Addon()->value)->exists())->toBeFalse();

    $this->actingAs($owner, 'web')->post("http://{$domain}/settings/billing/addons", ['module_id' => $inventory->id]);
    tenancy()->end();
    $second = AddonPurchase::query()->pending()->sole();

    $this->actingAs($owner, 'web')
        ->delete("http://{$domain}/settings/billing/addon-requests/{$second->id}")
        ->assertSessionHasNoErrors();
    tenancy()->end();

    expect($second->refresh()->status->equals(AddonPurchaseStatus::Withdrawn()))->toBeTrue();

    // A decided request can no longer be approved.
    $this->actingAs($staff, 'central')
        ->patch(centralUrl('central.tenants.addons.approve', [$tenant, $second]))
        ->assertSessionHasErrors('purchase');

    $tenant->delete();
});

test('an add-on already included in the plan cannot be requested', function () {
    [$tenant, $domain] = supportTenant('pro');
    $owner = supportTenantUser($tenant);

    $this->actingAs($owner, 'web')
        ->post("http://{$domain}/settings/billing/addons", ['module_id' => Module::where('slug', 'inventory')->sole()->id])
        ->assertSessionHasErrors('module_id');

    tenancy()->end();
    expect(AddonPurchase::count())->toBe(0);

    $tenant->delete();
});

test('a cancelled add-on keeps working until the end of the paid period', function () {
    [$tenant, $domain, $owner, $inventory] = addonTenant();
    $staff = supportStaff('billing');

    $this->actingAs($staff, 'central')
        ->post(centralUrl('central.tenants.addons.store', $tenant), ['module_id' => $inventory->id])
        ->assertSessionHasNoErrors();

    $addon = SubscriptionModule::query()->where('source', ModuleSource::Addon()->value)->sole();
    $periodEnd = $tenant->subscription->current_period_end;

    $this->actingAs($owner, 'web')
        ->delete("http://{$domain}/settings/billing/addons/{$addon->id}")
        ->assertSessionHasNoErrors();
    tenancy()->end();

    expect($addon->refresh()->ends_at->equalTo($periodEnd))->toBeTrue()
        ->and(app(TenantEntitlements::class)->activeModules($tenant))->toContain('inventory');

    Carbon::setTestNow($periodEnd->copy()->addHour());
    $this->artisan('subscriptions:end-addons')->assertSuccessful();

    expect($addon->refresh()->deactivated_at)->not->toBeNull()
        ->and(app(TenantEntitlements::class)->activeModules($tenant))->not->toContain('inventory');

    $tenant->delete();
});

test('add-on requests of another tenant are not reachable', function () {
    [$tenant, $domain, $owner, $inventory] = addonTenant();
    [$other] = supportTenant('starter');

    $this->actingAs($owner, 'web')->post("http://{$domain}/settings/billing/addons", ['module_id' => $inventory->id]);
    tenancy()->end();

    $this->actingAs(supportStaff('billing'), 'central')
        ->patch(centralUrl('central.tenants.addons.approve', [$other, AddonPurchase::sole()]))
        ->assertNotFound();

    $tenant->delete();
    $other->delete();
});

test('tenant users without the billing permission cannot see the subscription page', function () {
    [$tenant, $domain] = supportTenant('starter');
    $member = supportTenantUser($tenant, null);

    $this->actingAs($member, 'web')
        ->get("http://{$domain}/settings/billing")
        ->assertForbidden();

    $tenant->delete();
});
