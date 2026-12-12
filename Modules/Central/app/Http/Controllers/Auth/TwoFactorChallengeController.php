<?php

namespace Modules\Central\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use App\Services\Audit\AuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Events\RecoveryCodeReplaced;
use Laravel\Fortify\Fortify;
use Modules\Central\Http\Requests\TwoFactorChallengeRequest;

/**
 * Second login step for central staff with two-factor authentication: the
 * password was already checked (AuthenticatedSessionController::store()),
 * which left the staff id in the session until a TOTP or recovery code is
 * given. Built on Fortify's provider and recovery codes, with the console's
 * own routes (Fortify's routes are disabled).
 */
class TwoFactorChallengeController extends Controller
{
    public const LoginIdKey = 'central.login.id';

    public const LoginRememberKey = 'central.login.remember';

    public function create(Request $request): RedirectResponse|Response
    {
        if (! $this->challengedUser($request) instanceof CentralUser) {
            return redirect()->route('central.login');
        }

        return Inertia::render('Central/Auth/TwoFactorChallenge');
    }

    public function store(TwoFactorChallengeRequest $request, TwoFactorAuthenticationProvider $provider, AuditTrail $audit): RedirectResponse
    {
        $user = $this->challengedUser($request);

        if (! $user instanceof CentralUser) {
            return redirect()->route('central.login');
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

        $remember = (bool) $request->session()->pull(self::LoginRememberKey, false);
        $request->session()->forget(self::LoginIdKey);

        AuthenticatedSessionController::login($request, $user, $remember, $audit);

        return redirect()->intended(route('central.dashboard'));
    }

    private function challengedUser(Request $request): ?CentralUser
    {
        $userId = $request->session()->get(self::LoginIdKey);

        $user = $userId !== null ? CentralUser::query()->find($userId) : null;

        return $user?->hasEnabledTwoFactorAuthentication() ? $user : null;
    }
}
