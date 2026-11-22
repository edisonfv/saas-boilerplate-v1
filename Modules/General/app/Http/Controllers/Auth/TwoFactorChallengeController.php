<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Fortify;
use Modules\General\Http\Requests\TwoFactorChallengeRequest;

/**
 * Second login step for tenant users with two-factor authentication: the
 * password was already checked (AuthenticatedSessionController::store()),
 * which left the user id in the session until a TOTP or recovery code is
 * given. Built on Fortify's provider and recovery codes, with the app's own
 * routes (Fortify's routes are disabled).
 */
class TwoFactorChallengeController extends Controller
{
    public const LoginIdKey = 'login.id';

    public const LoginRememberKey = 'login.remember';

    public function create(Request $request): RedirectResponse|Response
    {
        if (! $this->challengedUser($request) instanceof User) {
            return redirect()->route('tenant.login');
        }

        return Inertia::render('General/Auth/TwoFactorChallenge');
    }

    public function store(TwoFactorChallengeRequest $request, TwoFactorAuthenticationProvider $provider): RedirectResponse
    {
        $user = $this->challengedUser($request);

        if (! $user instanceof User) {
            return redirect()->route('tenant.login');
        }

        if ($request->filled('recovery_code')) {
            $recoveryCode = $request->string('recovery_code')->toString();
            $code = collect($user->recoveryCodes())->first(
                fn (string $candidate): bool => hash_equals($candidate, $recoveryCode)
            );

            if ($code === null) {
                throw ValidationException::withMessages(['recovery_code' => __('The provided two factor recovery code was invalid.')]);
            }

            $user->replaceRecoveryCode($code);
            event(new RecoveryCodeReplaced($user, $code));
        } elseif (! $provider->verify(Fortify::currentEncrypter()->decrypt($user->two_factor_secret), $request->string('code')->toString())) {
            throw ValidationException::withMessages(['code' => __('The provided two factor authentication code was invalid.')]);
        }

        Auth::guard('web')->login($user, (bool) $request->session()->pull(self::LoginRememberKey, false));
        $request->session()->forget(self::LoginIdKey);
        $request->session()->regenerate();

        return redirect()->intended(route('tenant.dashboard'));
    }

    private function challengedUser(Request $request): ?User
    {
        $userId = $request->session()->get(self::LoginIdKey);

        $user = $userId !== null ? User::query()->find($userId) : null;

        return $user?->hasEnabledTwoFactorAuthentication() ? $user : null;
    }
}
