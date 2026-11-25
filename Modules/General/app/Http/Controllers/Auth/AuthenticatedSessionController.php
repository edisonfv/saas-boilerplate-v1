<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Modules\General\Http\Requests\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the tenant login page.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('General/Auth/Login', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Authenticate a tenant user session, or hand over to the two-factor
     * challenge when the user has it enabled.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $user = $request->validateCredentials();

        if ($user->hasEnabledTwoFactorAuthentication()) {
            $request->session()->put([
                TwoFactorChallengeController::LoginIdKey => $user->getKey(),
                TwoFactorChallengeController::LoginRememberKey => $request->boolean('remember'),
            ]);

            return redirect()->route('tenant.two-factor.login');
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(route('tenant.dashboard'));
    }

    /**
     * Destroy the tenant user session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('tenant.login');
    }
}
