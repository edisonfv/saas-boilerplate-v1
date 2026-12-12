<?php

namespace App\Services;

use App\Enums\AddonPurchaseStatus;
use App\Enums\AuditEvent;
use App\Enums\ModuleActivationAction;
use App\Enums\ModuleSource;
use App\Events\SubscriptionModuleChanged;
use App\Models\AddonPurchase;
use App\Models\CentralUser;
use App\Models\Module;
use App\Models\Subscription;
use App\Models\SubscriptionModule;
use App\Models\Tenant;
use App\Services\Audit\AuditTrail;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Add-on lifecycle for a tenant's subscription.
 *
 * A tenant requests an add-on (a module sellable as add-on, priced for the
 * subscription's billing cycle); the request stays Pending with its price
 * frozen until central staff approve it once it is paid — upgrades only take
 * effect when paid — which creates the addon SubscriptionModule and seeds the
 * module's permissions. Staff may also grant one directly. Cancelling keeps
 * the add-on until the end of the period already paid for; EndCancelledAddons
 * then withdraws it.
 *
 * Every step lands in the audit trail.
 */
class TenantAddons
{
    public function __construct(
        private TenantEntitlements $entitlements,
        private AuditTrail $audit,
    ) {}

    /**
     * Modules the subscription can add: active, sellable as add-on, with an
     * active price for its billing cycle, not already granted (by the plan or
     * an add-on) and not already requested.
     *
     * @return Collection<int, Module> each with its single matching price loaded in `prices`
     */
    public function available(Subscription $subscription): Collection
    {
        $takenModuleIds = $this->activeModules($subscription)->pluck('module_id')
            ->merge($subscription->addonPurchases()->pending()->pluck('module_id'))
            ->unique();

        return Module::query()
            ->where('is_active', true)
            ->where('sellable_as_addon', true)
            ->whereNotIn('id', $takenModuleIds)
            ->with(['prices' => fn ($query) => $query
                ->where('billing_period', $subscription->billing_period->value)
                ->where('is_active', true)])
            ->orderBy('name')
            ->get()
            ->filter(fn (Module $module): bool => $module->prices->isNotEmpty())
            ->values();
    }

    /**
     * Add-ons currently granted, including cancelled ones still running
     * until the end of the paid period.
     *
     * @return Collection<int, SubscriptionModule>
     */
    public function activeAddons(Subscription $subscription): Collection
    {
        return $this->activeModules($subscription)
            ->where('source', ModuleSource::Addon()->value)
            ->with('module')
            ->get();
    }

    /**
     * The tenant (or staff on its behalf) asks for an add-on. It stays
     * pending, at today's price, until it is approved.
     */
    public function request(Subscription $subscription, Module $module, ?Authenticatable $requester = null): AddonPurchase
    {
        $purchase = DB::transaction(function () use ($subscription, $module, $requester): AddonPurchase {
            $subscription = Subscription::query()->whereKey($subscription->getKey())->lockForUpdate()->sole();
            $available = $this->available($subscription)->firstWhere('id', $module->getKey());

            if (! $available instanceof Module) {
                throw ValidationException::withMessages([
                    'module_id' => 'Este add-on no está disponible para la suscripción (ya está incluido, contratado o solicitado, o no tiene precio para su periodo).',
                ]);
            }

            $price = $available->prices->sole();

            return AddonPurchase::create([
                'subscription_id' => $subscription->getKey(),
                'module_id' => $available->getKey(),
                'billing_period' => $subscription->billing_period,
                'unit_price' => $price->price,
                'currency' => $price->currency,
                'status' => AddonPurchaseStatus::Pending(),
                'requested_by_type' => $requester instanceof Model ? $requester->getMorphClass() : null,
                'requested_by_id' => $requester?->getAuthIdentifier(),
                'requested_by_name' => $requester instanceof Model ? $requester->getAttribute('name') : null,
            ]);
        }, attempts: 3);

        $this->audit->record(AuditEvent::AddonRequested(), $this->tenantOf($subscription), $this->describe($purchase, $module), actor: $requester);

        return $purchase;
    }

    /**
     * Staff confirm the add-on was paid: the module is granted right away.
     */
    public function approve(AddonPurchase $purchase, CentralUser $staff): SubscriptionModule
    {
        [$purchase, $addon] = DB::transaction(function () use ($purchase, $staff): array {
            $purchase = $this->lockPending($purchase);
            $subscription = Subscription::query()->whereKey($purchase->subscription_id)->lockForUpdate()->sole();

            if ($this->activeModules($subscription)->where('module_id', $purchase->module_id)->exists()) {
                throw ValidationException::withMessages([
                    'purchase' => 'La suscripción ya tiene este módulo activo.',
                ]);
            }

            $addon = $subscription->modules()->create([
                'module_id' => $purchase->module_id,
                'source' => ModuleSource::Addon(),
                'unit_price' => $purchase->unit_price,
                'currency' => $purchase->currency,
                'starts_at' => CarbonImmutable::now(),
            ]);

            $purchase->update([
                'status' => AddonPurchaseStatus::Approved(),
                'decided_by' => $staff->getKey(),
                'decided_at' => CarbonImmutable::now(),
                'subscription_module_id' => $addon->getKey(),
            ]);

            return [$purchase, $addon];
        }, attempts: 3);

        $tenant = $this->tenantOf($addon->subscription);
        $module = $addon->module;

        SubscriptionModuleChanged::dispatch($tenant, $module, ModuleActivationAction::Activated());
        $this->entitlements->forget($tenant);
        $this->audit->record(AuditEvent::AddonApproved(), $tenant, $this->describe($purchase, $module), actor: $staff);

        return $addon;
    }

    /**
     * Staff add an add-on directly (e.g. sold by phone and already paid).
     */
    public function grant(Subscription $subscription, Module $module, CentralUser $staff): SubscriptionModule
    {
        return $this->approve($this->request($subscription, $module, $staff), $staff);
    }

    public function reject(AddonPurchase $purchase, CentralUser $staff, ?string $note = null): AddonPurchase
    {
        $purchase = DB::transaction(function () use ($purchase, $staff, $note): AddonPurchase {
            $purchase = $this->lockPending($purchase);

            $purchase->update([
                'status' => AddonPurchaseStatus::Rejected(),
                'decided_by' => $staff->getKey(),
                'decided_at' => CarbonImmutable::now(),
                'note' => $note,
            ]);

            return $purchase;
        });

        $this->audit->record(AuditEvent::AddonRejected(), $this->tenantOf($purchase->subscription), [
            ...$this->describe($purchase, $purchase->module),
            'note' => $note,
        ], actor: $staff);

        return $purchase;
    }

    /**
     * The tenant takes back a request nobody decided on yet.
     */
    public function withdraw(AddonPurchase $purchase, ?Authenticatable $by = null): AddonPurchase
    {
        $purchase = DB::transaction(function () use ($purchase): AddonPurchase {
            $purchase = $this->lockPending($purchase);
            $purchase->update(['status' => AddonPurchaseStatus::Withdrawn()]);

            return $purchase;
        });

        $this->audit->record(AuditEvent::AddonCancelled(), $this->tenantOf($purchase->subscription), [
            ...$this->describe($purchase, $purchase->module),
            'stage' => 'request',
        ], actor: $by);

        return $purchase;
    }

    /**
     * Cancels an active add-on. It keeps working until the end of the period
     * already paid for (or ends now if the period is already over).
     */
    public function cancel(SubscriptionModule $addon, ?Authenticatable $by = null): SubscriptionModule
    {
        $addon = DB::transaction(function () use ($addon): SubscriptionModule {
            $addon = SubscriptionModule::query()->whereKey($addon->getKey())->lockForUpdate()->sole();

            if (! $addon->source->equals(ModuleSource::Addon()) || $addon->ends_at !== null) {
                throw ValidationException::withMessages([
                    'addon' => 'Este add-on ya está cancelado o viene incluido en el plan.',
                ]);
            }

            $now = CarbonImmutable::now();
            $periodEnd = $addon->subscription->current_period_end?->toImmutable();

            $addon->update(['ends_at' => $periodEnd !== null && $periodEnd->gt($now) ? $periodEnd : $now]);

            return $addon;
        });

        $tenant = $this->tenantOf($addon->subscription);

        $this->audit->record(AuditEvent::AddonCancelled(), $tenant, [
            'module' => $addon->module->name,
            'ends_at' => $addon->ends_at?->toIso8601String(),
        ], actor: $by);

        $this->deactivateEnded();

        return $addon;
    }

    /**
     * Withdraws add-ons whose end date passed: the module stops being granted
     * (unless the plan grants it too) and the tenant's cached entitlements
     * are refreshed. Returns how many add-ons were processed.
     */
    public function deactivateEnded(): int
    {
        $processed = 0;

        SubscriptionModule::query()
            ->where('source', ModuleSource::Addon()->value)
            ->whereNull('deactivated_at')
            ->whereNotNull('ends_at')
            ->where('ends_at', '<=', CarbonImmutable::now())
            ->with(['subscription', 'module'])
            ->lazyById()
            ->each(function (SubscriptionModule $addon) use (&$processed): void {
                $addon->update(['deactivated_at' => CarbonImmutable::now()]);

                $stillGranted = $this->activeModules($addon->subscription)
                    ->where('module_id', $addon->module_id)
                    ->exists();

                $tenant = $this->tenantOf($addon->subscription);

                if (! $stillGranted) {
                    SubscriptionModuleChanged::dispatch($tenant, $addon->module, ModuleActivationAction::Deactivated());
                }

                $this->entitlements->forget($tenant);
                $processed++;
            });

        return $processed;
    }

    /**
     * @return HasMany<SubscriptionModule, Subscription>
     */
    private function activeModules(Subscription $subscription)
    {
        $now = CarbonImmutable::now();

        return $subscription->modules()
            ->where('starts_at', '<=', $now)
            ->where(fn ($endsAt) => $endsAt->whereNull('ends_at')->orWhere('ends_at', '>', $now));
    }

    private function lockPending(AddonPurchase $purchase): AddonPurchase
    {
        $purchase = AddonPurchase::query()->whereKey($purchase->getKey())->lockForUpdate()->sole();

        if (! $purchase->status->equals(AddonPurchaseStatus::Pending())) {
            throw ValidationException::withMessages([
                'purchase' => 'Esta solicitud de add-on ya fue resuelta.',
            ]);
        }

        return $purchase;
    }

    private function tenantOf(Subscription $subscription): Tenant
    {
        return tenancy()->central(fn (): Tenant => Tenant::query()->findOrFail($subscription->tenant_id));
    }

    /**
     * @return array<string, mixed>
     */
    private function describe(AddonPurchase $purchase, Module $module): array
    {
        return [
            'module' => $module->name,
            'price' => "{$purchase->unit_price} {$purchase->currency}",
            'billing_period' => $purchase->billing_period->value,
        ];
    }
}
