<?php

use SaasCore\Database\Seeders\CatalogSeeder;
use SaasCore\Enums\BillingPeriod;
use SaasCore\Http\Middleware\EnsureTenantHasFeature;
use SaasCore\Models\Plan;
use SaasCore\Models\Tenant;
use SaasCore\Services\TenantPlanSubscriber;
use Symfony\Component\HttpKernel\Exception\HttpException;

test('the middleware allows the request through for a feature the tenant has', function () {
    $this->seed(CatalogSeeder::class);

    $plan = Plan::where('slug', 'starter')->sole();
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    app(TenantPlanSubscriber::class)->subscribe($tenant, $plan, BillingPeriod::Monthly());

    $tenant->run(function () {
        $middleware = app(EnsureTenantHasFeature::class);

        $result = $middleware->handle(request(), fn ($request) => response('passed'), 'basic_reports');

        expect($result->getContent())->toBe('passed');
    });

    $tenant->delete();
});

test('the middleware aborts with 403 for a feature the tenant does not have', function () {
    $this->seed(CatalogSeeder::class);

    $plan = Plan::where('slug', 'starter')->sole();
    $tenant = Tenant::create(['id' => 'tenant-'.uniqid()]);
    app(TenantPlanSubscriber::class)->subscribe($tenant, $plan, BillingPeriod::Monthly());

    $tenant->run(function () {
        $middleware = app(EnsureTenantHasFeature::class);

        expect(fn () => $middleware->handle(request(), fn ($request) => 'passed', 'advanced_reports'))
            ->toThrow(HttpException::class);
    });

    $tenant->delete();
});
