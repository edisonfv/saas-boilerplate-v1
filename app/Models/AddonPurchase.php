<?php

namespace App\Models;

use App\Enums\AddonPurchaseStatus;
use App\Enums\BillingPeriod;
use App\Models\Concerns\UsesUuidPrimaryKey;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * One add-on a tenant asked for (or staff granted), with the price frozen at
 * that moment. Approval — once paid — creates the addon SubscriptionModule;
 * see App\Services\TenantAddons. This is the record a future invoice or
 * payment attaches to.
 *
 * @property string $id
 * @property string $subscription_id
 * @property string $module_id
 * @property BillingPeriod $billing_period
 * @property string $unit_price
 * @property string $currency
 * @property AddonPurchaseStatus $status
 * @property string|null $requested_by_type
 * @property string|null $requested_by_id
 * @property string|null $requested_by_name
 * @property string|null $decided_by
 * @property Carbon|null $decided_at
 * @property string|null $note
 * @property string|null $subscription_module_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['subscription_id', 'module_id', 'billing_period', 'unit_price', 'currency', 'status', 'requested_by_type', 'requested_by_id', 'requested_by_name', 'decided_by', 'decided_at', 'note', 'subscription_module_id'])]
class AddonPurchase extends Model
{
    use CentralConnection, UsesUuidPrimaryKey;

    /**
     * @return BelongsTo<Subscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * @return BelongsTo<Module, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * @return BelongsTo<CentralUser, $this>
     */
    public function decider(): BelongsTo
    {
        return $this->belongsTo(CentralUser::class, 'decided_by');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AddonPurchaseStatus::Pending()->value);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'billing_period' => BillingPeriod::class,
            'status' => AddonPurchaseStatus::class,
            'decided_at' => 'datetime',
        ];
    }
}
