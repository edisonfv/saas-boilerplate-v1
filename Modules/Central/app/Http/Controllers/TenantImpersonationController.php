<?php

namespace Modules\Central\Http\Controllers;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Audit\AuditTrail;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Modules\Central\Http\Requests\ImpersonateTenantUserRequest;
use Stancl\Tenancy\Database\Models\ImpersonationToken;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets central staff open a tenant workspace logged in as one of its users,
 * through stancl/tenancy's UserImpersonation feature: a one-time token is
 * stored centrally and redeemed on the tenant domain within its TTL
 * (see Modules\General\Http\Controllers\Auth\ImpersonationController).
 */
class TenantImpersonationController extends Controller
{
    public function store(ImpersonateTenantUserRequest $request, Tenant $tenant, AuditTrail $audit): Response
    {
        $domain = $tenant->domains()->value('domain');

        if ($domain === null) {
            throw ValidationException::withMessages([
                'user_id' => 'El tenant no tiene un dominio configurado.',
            ]);
        }

        $userId = $request->validated('user_id');

        $user = $tenant->run(fn (): ?User => $userId !== null
            ? User::query()->find($userId)
            : User::query()->whereHas('roles', fn ($roles) => $roles->where('name', 'owner'))->oldest()->first());

        if ($user === null) {
            throw ValidationException::withMessages([
                'user_id' => 'No se encontró el usuario a suplantar en este tenant.',
            ]);
        }

        $staff = $request->user('central');
        $tenantUrl = $request->getScheme().'://'.$domain;

        $token = ImpersonationToken::create([
            'tenant_id' => $tenant->getTenantKey(),
            'user_id' => $user->getKey(),
            'auth_guard' => 'web',
            'redirect_url' => $tenantUrl.'/dashboard',
            'impersonator_id' => $staff->getKey(),
            'impersonator_name' => $staff->name,
            'return_url' => route('central.tenants.show', $tenant),
        ]);

        $audit->record(AuditEvent::ImpersonationStarted(), $tenant, [
            'user_id' => $user->getKey(),
            'user_name' => $user->name,
            'user_email' => $user->email,
        ]);

        return Inertia::location($tenantUrl.'/impersonate/'.$token->token);
    }
}
