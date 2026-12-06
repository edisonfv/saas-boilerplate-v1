<?php

namespace Modules\Central\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Tenant;
use App\Services\TenantPresenter;
use Inertia\Inertia;
use Inertia\Response;

/**
 * "Actividad" tab of a tenant: its slice of the audit trail.
 */
class TenantActivityController extends Controller
{
    public function index(Tenant $tenant, TenantPresenter $presenter): Response
    {
        return Inertia::render('Central/Tenants/Activity', [
            'header' => $presenter->header($tenant),
            'entries' => AuditLog::query()
                ->forTenant($tenant->getTenantKey())
                ->latest('created_at')
                ->paginate(25)
                ->through(fn (AuditLog $entry): array => AuditLogController::present($entry)),
        ]);
    }
}
