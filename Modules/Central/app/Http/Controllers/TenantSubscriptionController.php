<?php

namespace Modules\Central\Http\Controllers;

use App\Enums\AuditEvent;
use App\Enums\ModuleSource;
use App\Enums\SubscriptionChangeStatus;
use App\Enums\SubscriptionChangeType;
use App\Http\Controllers\Controller;
use App\Models\AddonPurchase;
use App\Models\Module;
use App\Models\Plan;
use App\Models\PlanPrice;
use App\Models\Subscription;
use App\Models\SubscriptionChange;
use App\Models\SubscriptionModule;
use App\Models\Tenant;
use App\Services\Audit\AuditTrail;
use App\Services\TenantAddons;
use App\Services\TenantPlanSubscriber;
use App\Services\TenantPresenter;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Central\Http\Requests\ChangeTenantPlanRequest;
use RuntimeException;

/**
 * "Suscripción" tab of a tenant in the central console: plan, plan changes,
 * modules and add-on requests.
 */
class TenantSubscriptionController extends Controller
{
    public function show(Request $request, Tenant $tenant, TenantPresenter $presenter, TenantAddons $addons): Response
    {
        $subscription = $tenant->subscription()->with('plan')->first();

        return Inertia::render('Central/Tenants/Subscription', [
            'header' => $presenter->header($tenant),
            'can' => [
                'manage' => $request->user()->can('central.subscriptions.update'),
            ],
            'subscription' => $subscription ? [
                'plan_id' => $subscription->plan_id,
                'plan_name' => $subscription->plan->name,
                'billing_period' => $subscription->billing_period->value,
                'billing_period_label' => $subscription->billing_period->label,
                'price' => $subscription->price,
                'currency' => $subscription->currency,
                'status' => $subscription->status->value,
                'status_label' => $subscription->status->label,
                'current_period_start' => $subscription->current_period_start,
                'current_period_end' => $subscription->current_period_end,
            ] : null,
            'pendingChange' => $subscription ? $this->pendingChange($subscription) : null,
            'plans' => $subscription ? $this->plansFor($subscription) : [],
            'modules' => $subscription ? $this->modules($subscription) : [],
            'availableAddons' => $subscription ? $addons->available($subscription)->map(fn (Module $module): array => [
                'id' => $module->id,
                'name' => $module->name,
                'price' => $module->prices->first()?->price,
                'currency' => $module->prices->first()?->currency,
            ])->values() : [],
            'purchases' => $subscription ? $subscription->addonPurchases()
                ->with(['module:id,name', 'decider:id,name'])
                ->latest()
                ->limit(30)
                ->get()
                ->map(fn (AddonPurchase $purchase): array => self::presentPurchase($purchase)) : [],
        ]);
    }

    /**
     * Staff move the tenant to another plan. A more expensive plan is an
     * upgrade (applied now, staff confirm it was paid); a cheaper one is a
     * downgrade, scheduled for the end of the paid period.
     */
    public function changePlan(ChangeTenantPlanRequest $request, Tenant $tenant, TenantPlanSubscriber $subscriber, AuditTrail $audit): RedirectResponse
    {
        $subscription = $tenant->subscription()->with('plan')->firstOrFail();
        $plan = Plan::query()->findOrFail($request->string('plan_id')->toString());
        $type = $this->changeType($subscription, $plan);

        try {
            $change = $subscriber->changePlan($tenant, $plan, $type);
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['plan_id' => $exception->getMessage()]);
        }

        $audit->record(AuditEvent::PlanChangeRequested(), $tenant, [
            'from' => $subscription->plan->name,
            'to' => $plan->name,
            'type' => $type->value,
            'effective_at' => $change->effective_at->toIso8601String(),
        ]);

        return back()->with('status', $type->equals(SubscriptionChangeType::Upgrade()) ? 'plan-upgraded' : 'plan-downgrade-scheduled');
    }

    public function cancelChange(Tenant $tenant, SubscriptionChange $subscriptionChange, TenantPlanSubscriber $subscriber, AuditTrail $audit): RedirectResponse
    {
        try {
            $subscriber->cancelChange($subscriptionChange);
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['change' => $exception->getMessage()]);
        }

        $audit->record(AuditEvent::PlanChangeCancelled(), $tenant, [
            'to' => $subscriptionChange->toPlan?->name,
            'type' => $subscriptionChange->type->value,
        ]);

        return back()->with('status', 'plan-change-cancelled');
    }

    /**
     * @return array<string, mixed>
     */
    public static function presentPurchase(AddonPurchase $purchase): array
    {
        return [
            'id' => $purchase->id,
            'module_name' => $purchase->module?->name,
            'unit_price' => $purchase->unit_price,
            'currency' => $purchase->currency,
            'billing_period_label' => $purchase->billing_period->label,
            'status' => $purchase->status->value,
            'status_label' => $purchase->status->label,
            'requested_by_name' => $purchase->requested_by_name,
            'decided_by_name' => $purchase->decider?->name,
            'decided_at' => $purchase->decided_at,
            'note' => $purchase->note,
            'created_at' => $purchase->created_at,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function pendingChange(Subscription $subscription): ?array
    {
        $change = $subscription->changes()
            ->where('status', SubscriptionChangeStatus::Pending()->value)
            ->with('toPlan:id,name')
            ->first();

        return $change ? [
            'id' => $change->id,
            'to_plan_name' => $change->toPlan?->name,
            'type' => $change->type->value,
            'type_label' => $change->type->label,
            'effective_at' => $change->effective_at,
        ] : null;
    }

    /**
     * Plans the subscription can move to, priced for its billing cycle.
     *
     * @return list<array{id: string, name: string, price: string, currency: string, type: string, type_label: string}>
     */
    private function plansFor(Subscription $subscription): array
    {
        return Plan::query()
            ->where('is_active', true)
            ->whereKeyNot($subscription->plan_id)
            ->with(['prices' => fn ($query) => $query
                ->where('billing_period', $subscription->billing_period->value)
                ->where('is_active', true)])
            ->orderBy('name')
            ->get()
            ->filter(fn (Plan $plan): bool => $plan->prices->isNotEmpty())
            ->map(function (Plan $plan) use ($subscription): array {
                /** @var PlanPrice $price */
                $price = $plan->prices->first();
                $type = $this->changeType($subscription, $plan);

                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => $price->price,
                    'currency' => $price->currency,
                    'type' => $type->value,
                    'type_label' => $type->label,
                ];
            })
            ->values()
            ->all();
    }

    private function changeType(Subscription $subscription, Plan $plan): SubscriptionChangeType
    {
        $newPrice = $plan->prices()
            ->where('billing_period', $subscription->billing_period->value)
            ->where('is_active', true)
            ->value('price');

        return (float) $newPrice > (float) $subscription->price
            ? SubscriptionChangeType::Upgrade()
            : SubscriptionChangeType::Downgrade();
    }

    /**
     * Module rows currently granting access (plan and add-on).
     *
     * @return list<array<string, mixed>>
     */
    private function modules(Subscription $subscription): array
    {
        $now = CarbonImmutable::now();

        return $subscription->modules()
            ->with('module:id,name')
            ->where('starts_at', '<=', $now)
            ->where(fn ($endsAt) => $endsAt->whereNull('ends_at')->orWhere('ends_at', '>', $now))
            ->get()
            ->sortBy(fn (SubscriptionModule $row): string => $row->module?->name ?? '')
            ->map(fn (SubscriptionModule $row): array => [
                'id' => $row->id,
                'module_name' => $row->module?->name,
                'source' => $row->source->value,
                'source_label' => $row->source->label,
                'unit_price' => $row->unit_price,
                'currency' => $row->currency,
                'starts_at' => $row->starts_at,
                'ends_at' => $row->ends_at,
                'cancellable' => $row->source->equals(ModuleSource::Addon()) && $row->ends_at === null,
            ])
            ->values()
            ->all();
    }
}
