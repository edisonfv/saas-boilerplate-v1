<?php

namespace Modules\Central\Http\Controllers\Auth;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use App\Services\Audit\AuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Central\Http\Requests\CentralLoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the platform staff login page.
     */
    public function create(): Response
    {
        return Inertia::render('Central/Auth/Login');
    }

    /**
     * Authenticate a platform staff session, or hand over to the two-factor
     * challenge when the staff member turned it on.
     */
    public function store(CentralLoginRequest $request, AuditTrail $audit): RedirectResponse
    {
        $user = $request->validateCredentials();

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put([
                TwoFactorChallengeController::LoginIdKey => $user->getKey(),
                TwoFactorChallengeController::LoginRememberKey => $request->boolean('remember'),
            ]);

            return redirect()->route('central.two-factor.login');
        }

        self::login($request, $user, $request->boolean('remember'), $audit);

        return redirect()->intended(route('central.dashboard'));
    }

    /**
     * Destroy the platform staff session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('central')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('central.login');
    }

    /**
     * Start the staff session once every login step passed, and record it.
     */
    public static function login(Request $request, CentralUser $user, bool $remember, AuditTrail $audit): void
    {
        Auth::guard('central')->login($user, $remember);

        $request->session()->regenerate();

        $audit->record(AuditEvent::StaffLoggedIn(), $user, [
            'two_factor' => $user->hasEnabledTwoFactorAuthentication(),
        ], actor: $user);
    }
}
