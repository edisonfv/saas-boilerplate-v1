<?php

use SaasCore\Database\Seeders\CatalogSeeder;
use SaasCore\Enums\BillingPeriod;
use SaasCore\Enums\SubscriptionChangeStatus;
use SaasCore\Enums\SubscriptionChangeType;
use SaasCore\Models\Plan;
use SaasCore\Models\Tenant;
use SaasCore\Services\TenantPlanSubscriber;

test('the command applies due (past effective_at) pending changes, but leaves future ones untouched', function () {
    $this->seed(CatalogSeeder::class);

    $starter = Plan::where('slug', 'starter')->sole();
    $pro = Plan::where('slug', 'pro')->sole();

    $dueTenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $subscriber = app(TenantPlanSubscriber::class);
    $subscriber->subscribe($dueTenant, $pro, BillingPeriod::Monthly());
    $dueChange = $subscriber->changePlan($dueTenant, $starter, SubscriptionChangeType::Downgrade());
    $dueChange->update(['effective_at' => now()->subDay()]);

    $futureTenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    $subscriber->subscribe($futureTenant, $pro, BillingPeriod::Monthly());
    $futureChange = $subscriber->changePlan($futureTenant, $starter, SubscriptionChangeType::Downgrade());

    $this->artisan('subscriptions:apply-scheduled-changes')->assertSuccessful();

    $dueChange->refresh();
    $futureChange->refresh();

    expect($dueChange->status->equals(SubscriptionChangeStatus::Applied()))->toBeTrue()
        ->and($dueChange->applied_at)->not->toBeNull()
        ->and($dueTenant->subscription()->sole()->plan_id)->toBe($starter->id);

    expect($futureChange->status->equals(SubscriptionChangeStatus::Pending()))->toBeTrue()
        ->and($futureTenant->subscription()->sole()->plan_id)->toBe($pro->id);

    $inventoryEnded = $dueTenant->subscription()->sole()->modules()
        ->whereHas('module', fn ($q) => $q->where('slug', 'inventory'))
        ->whereNotNull('ends_at')
        ->exists();

    expect($inventoryEnded)->toBeTrue();

    $dueTenant->delete();
    $futureTenant->delete();
});
