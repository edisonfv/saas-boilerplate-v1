<?php

namespace Modules\Central\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AddonPurchase;
use App\Models\Module;
use App\Models\SubscriptionModule;
use App\Models\Tenant;
use App\Services\TenantAddons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Staff side of the add-on flow (App\Services\TenantAddons): grant an add-on
 * directly, approve or reject a tenant's request once its payment is
 * checked, and cancel an active add-on at the end of its paid period.
 */
class TenantAddonController extends Controller
{
    public function store(Request $request, Tenant $tenant, TenantAddons $addons): RedirectResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'uuid'],
        ]);

        $addons->grant(
            $tenant->subscription()->firstOrFail(),
            Module::query()->findOrFail($validated['module_id']),
            $request->user('central'),
        );

        return back()->with('status', 'addon-granted');
    }

    public function approve(Request $request, Tenant $tenant, AddonPurchase $addonPurchase, TenantAddons $addons): RedirectResponse
    {
        $addons->approve($addonPurchase, $request->user('central'));

        return back()->with('status', 'addon-approved');
    }

    public function reject(Request $request, Tenant $tenant, AddonPurchase $addonPurchase, TenantAddons $addons): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $addons->reject($addonPurchase, $request->user('central'), $validated['note'] ?? null);

        return back()->with('status', 'addon-rejected');
    }

    public function cancel(Request $request, Tenant $tenant, SubscriptionModule $subscriptionModule, TenantAddons $addons): RedirectResponse
    {
        $addons->cancel($subscriptionModule, $request->user('central'));

        return back()->with('status', 'addon-cancelled');
    }
}
