<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * Lifecycle of an add-on purchase (App\Models\AddonPurchase): requested by
 * the tenant, then approved by central staff once paid (which activates the
 * module), rejected, or withdrawn by the tenant before a decision.
 *
 * @method static self Pending()
 * @method static self Approved()
 * @method static self Rejected()
 * @method static self Withdrawn()
 */
final class AddonPurchaseStatus extends Enum
{
    /**
     * Display labels for the frontend. Never compare against these — use
     * ->equals()/->value for that. Labels are for presentation only.
     *
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return [
            'Pending' => 'Pendiente de pago',
            'Approved' => 'Activado',
            'Rejected' => 'Rechazado',
            'Withdrawn' => 'Retirado',
        ];
    }
}
