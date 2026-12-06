<?php

namespace Modules\Central\Http\Controllers;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CentralUser;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Read-only view of the platform audit trail (App\Models\AuditLog).
 */
class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $entries = QueryBuilder::for(AuditLog::class)
            ->allowedFilters(
                AllowedFilter::exact('event'),
                AllowedFilter::exact('tenant', 'tenant_id'),
                AllowedFilter::callback('search', fn (Builder $query, string $value) => $query
                    ->where(fn (Builder $search) => $search
                        ->where('actor_name', 'like', "%{$value}%")
                        ->orWhere('tenant_id', 'like', "%{$value}%")
                        ->orWhere('ip_address', 'like', "%{$value}%"))),
            )
            ->defaultSort('-created_at')
            ->allowedSorts('created_at')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (AuditLog $entry): array => self::present($entry));

        return Inertia::render('Central/Audit/Index', [
            'entries' => $entries,
            'events' => AuditEvent::toArray(),
            'tenants' => Tenant::query()->orderBy('id')->pluck('id'),
        ]);
    }

    /**
     * @return array{id: string, event: string, event_label: string, actor_name: string, actor_kind: string, tenant_id: string|null, subject: string|null, properties: array<string, mixed>, ip_address: string|null, created_at: mixed}
     */
    public static function present(AuditLog $entry): array
    {
        return [
            'id' => $entry->id,
            'event' => $entry->event->value,
            'event_label' => $entry->event->label,
            'actor_name' => $entry->actor_name ?? 'Sistema',
            'actor_kind' => match (Relation::getMorphedModel((string) $entry->actor_type)) {
                CentralUser::class => 'Staff',
                User::class => 'Usuario del tenant',
                default => 'Sistema',
            },
            'tenant_id' => $entry->tenant_id,
            'subject' => $entry->subject_type !== null ? "{$entry->subject_type}:{$entry->subject_id}" : null,
            'properties' => $entry->properties ?? [],
            'ip_address' => $entry->ip_address,
            'created_at' => $entry->created_at,
        ];
    }
}
