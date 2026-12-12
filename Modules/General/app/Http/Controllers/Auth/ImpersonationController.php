<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use App\Services\Audit\AuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Stancl\Tenancy\Database\Models\ImpersonationToken;
use Stancl\Tenancy\Features\UserImpersonation;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tenant side of central staff impersonation: redeems the one-time token
 * issued by Modules\Central\Http\Controllers\TenantImpersonationController
 * and lets the staff member go back to the central console.
 */
class ImpersonationController extends Controller
{
    /**
     * Session key holding who is impersonating and where to return.
     */
    public const SessionKey = 'impersonator';

    public function start(Request $request, string $token): RedirectResponse
    {
        $impersonation = ImpersonationToken::query()->findOrFail($token);

        $impersonator = [
            'id' => $impersonation->getAttribute('impersonator_id'),
            'name' => $impersonation->getAttribute('impersonator_name'),
            'return_url' => $impersonation->getAttribute('return_url'),
        ];

        // Checks tenant + TTL, logs the user in and deletes the token.
        $response = UserImpersonation::makeResponse($impersonation);

        $request->session()->regenerate();
        $request->session()->put(self::SessionKey, $impersonator);

        return $response;
    }

    public function leave(Request $request, AuditTrail $audit): Response
    {
        $impersonator = $request->session()->get(self::SessionKey);

        abort_if($impersonator === null, 403);

        $impersonatedUser = $request->user('web');
        $staffId = $impersonator['id'] ?? null;
        $staff = $staffId !== null
            ? tenancy()->central(fn (): ?CentralUser => CentralUser::query()->find($staffId))
            : null;

        $audit->record(AuditEvent::ImpersonationEnded(), properties: [
            'user_id' => $impersonatedUser?->getAuthIdentifier(),
            'user_name' => $impersonatedUser?->name,
            'impersonator_name' => $impersonator['name'] ?? null,
        ], actor: $staff);

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Inertia::location($impersonator['return_url'] ?? '/login');
    }
}
