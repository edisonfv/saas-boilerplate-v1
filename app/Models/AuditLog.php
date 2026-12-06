<?php

namespace App\Models;

use App\Enums\AuditEvent;
use App\Models\Concerns\UsesUuidPrimaryKey;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * Append-only entry of the platform audit trail: who did what, to what and
 * when. Written by App\Services\Audit\AuditTrail; always on the central
 * connection, so tenant-side actions (an owner requesting an add-on) land in
 * the same trail as staff actions.
 *
 * The actor is stored as its morph alias + id plus a name snapshot, because a
 * tenant user lives in another database and staff may be deleted later.
 *
 * @property string $id
 * @property AuditEvent $event
 * @property string|null $actor_type
 * @property string|null $actor_id
 * @property string|null $actor_name
 * @property string|null $subject_type
 * @property string|null $subject_id
 * @property string|null $tenant_id
 * @property array<string, mixed>|null $properties
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property CarbonImmutable $created_at
 */
#[Fillable(['event', 'actor_type', 'actor_id', 'actor_name', 'subject_type', 'subject_id', 'tenant_id', 'properties', 'ip_address', 'user_agent', 'created_at'])]
class AuditLog extends Model
{
    use CentralConnection, UsesUuidPrimaryKey;

    public const UPDATED_AT = null;

    /**
     * Entries about one tenant, including the ones done from inside it.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForTenant(Builder $query, string $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event' => AuditEvent::class,
            'properties' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
