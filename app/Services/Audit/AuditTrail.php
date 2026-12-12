<?php

namespace App\Services\Audit;

use App\Enums\AuditEvent;
use App\Models\AuditLog;
use App\Models\CentralUser;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Writes the platform audit trail (App\Models\AuditLog).
 *
 * Laravel has no built-in audit log and adding a package needs approval, so
 * this stays a small explicit recorder: callers say what happened right where
 * it happens, instead of model observers guessing intent from dirty columns.
 *
 * The actor defaults to whoever is signed in — central staff first, then a
 * tenant user — and the tenant defaults to the subject (when it is a tenant)
 * or to the tenant currently initialized.
 */
class AuditTrail
{
    public function __construct(private Request $request) {}

    /**
     * @param  array<string, mixed>  $properties  Extra context (old/new values, names…), shown as-is.
     */
    public function record(
        AuditEvent $event,
        ?Model $subject = null,
        array $properties = [],
        ?Tenant $tenant = null,
        ?Authenticatable $actor = null,
    ): AuditLog {
        $actor ??= $this->currentActor();
        $tenant ??= $subject instanceof Tenant ? $subject : $this->currentTenant();

        return AuditLog::create([
            'event' => $event,
            'actor_type' => $actor instanceof Model ? $actor->getMorphClass() : null,
            'actor_id' => $actor?->getAuthIdentifier(),
            'actor_name' => $actor instanceof CentralUser || $actor instanceof User ? $actor->name : null,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'tenant_id' => $tenant?->getTenantKey(),
            'properties' => $properties === [] ? null : $properties,
            'ip_address' => app()->runningInConsole() ? null : $this->request->ip(),
            'user_agent' => app()->runningInConsole() ? null : $this->request->userAgent(),
        ]);
    }

    private function currentActor(): ?Authenticatable
    {
        return auth('central')->user() ?? (tenancy()->initialized ? auth('web')->user() : null);
    }

    private function currentTenant(): ?Tenant
    {
        $tenant = tenancy()->tenant;

        return $tenant instanceof Tenant ? $tenant : null;
    }
}
