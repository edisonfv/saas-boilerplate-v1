<?php

namespace Modules\General\Http\Controllers\Settings;

use App\Enums\AddonPurchaseStatus;
use App\Http\Controllers\Controller;
use App\Models\AddonPurchase;
use App\Models\Module;
use App\Models\Subscription;
use App\Models\SubscriptionModule;
use App\Models\Tenant;
use App\Services\TenantAddons;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The tenant's own view of its subscription: plan, add-ons, and add-on
 * requests. Subscriptions live in the central database, so every read and
 * write runs inside tenancy()->central().
 */
class BillingController extends Controller
{
    public function show(Request $request, TenantAddons $addons): Response
    {
        $data = tenancy()->central(function (Tenant $tenant) use ($addons): array {
            $subscription = $tenant->subscription()->with('plan')->first();

            if ($subscription === null) {
                return ['subscription' => null, 'addons' => [], 'availableAddons' => [], 'purchases' => []];
            }

            return [
                'subscription' => [
                    'plan_name' => $subscription->plan->name,
                    'billing_period_label' => $subscription->billing_period->label,
                    'price' => $subscription->price,
                    'currency' => $subscription->currency,
                    'status' => $subscription->status->value,
                    'status_label' => $subscription->status->label,
                    'current_period_end' => $subscription->current_period_end,
                ],
                'addons' => $addons->activeAddons($subscription)->map(fn (SubscriptionModule $addon): array => [
                    'id' => $addon->id,
                    'name' => $addon->module->name,
                    'unit_price' => $addon->unit_price,
                    'currency' => $addon->currency,
                    'ends_at' => $addon->ends_at,
                ])->values()->all(),
                'availableAddons' => $addons->available($subscription)->map(fn (Module $module): array => [
                    'id' => $module->id,
                    'name' => $module->name,
                    'price' => $module->prices->first()?->price,
                    'currency' => $module->prices->first()?->currency,
                ])->values()->all(),
                'purchases' => $subscription->addonPurchases()
                    ->with('module:id,name')
                    ->latest()
                    ->limit(20)
                    ->get()
                    ->map(fn (AddonPurchase $purchase): array => [
                        'id' => $purchase->id,
                        'module_name' => $purchase->module?->name,
                        'unit_price' => $purchase->unit_price,
                        'currency' => $purchase->currency,
                        'status' => $purchase->status->value,
                        'status_label' => $purchase->status->label,
                        'note' => $purchase->note,
                        'created_at' => $purchase->created_at,
                    ])->all(),
            ];
        });

        return Inertia::render('General/Settings/Billing', [
            ...$data,
            'can' => [
                'manage' => $request->user()->can('tenant.billing.update'),
            ],
        ]);
    }

    /**
     * Asks for an add-on. It is activated by the platform once paid.
     */
    public function store(Request $request, TenantAddons $addons): RedirectResponse
    {
        $validated = $request->validate([
            'module_id' => ['required', 'uuid'],
        ]);
        $user = $request->user();

        tenancy()->central(fn (Tenant $tenant) => $addons->request(
            $this->subscriptionOf($tenant),
            Module::query()->findOrFail($validated['module_id']),
            $user,
        ));

        return back()->with('status', 'addon-requested');
    }

    public function withdraw(Request $request, string $purchase, TenantAddons $addons): RedirectResponse
    {
        $user = $request->user();

        tenancy()->central(fn (Tenant $tenant) => $addons->withdraw(
            $tenant->addonPurchases()
                ->where('addon_purchases.status', AddonPurchaseStatus::Pending()->value)
                ->findOrFail($purchase),
            $user,
        ));

        return back()->with('status', 'addon-withdrawn');
    }

    /**
     * Cancels an add-on; it keeps working until the end of the paid period.
     */
    public function cancel(Request $request, string $addon, TenantAddons $addons): RedirectResponse
    {
        $user = $request->user();

        tenancy()->central(fn (Tenant $tenant) => $addons->cancel(
            $tenant->subscriptionModules()->findOrFail($addon),
            $user,
        ));

        return back()->with('status', 'addon-cancelled');
    }

    private function subscriptionOf(Tenant $tenant): Subscription
    {
        return $tenant->subscription()->firstOrFail();
    }
}
