<?php

namespace Modules\General\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;

/**
 * The tenant user's own two-factor authentication settings, built on
 * Laravel Fortify's actions. Every route here sits behind
 * "password.confirm", since it shows the secret and recovery codes.
 */
class SecurityController extends Controller
{
    public function edit(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user('web');

        $pending = $user->two_factor_secret !== null && ! $user->hasEnabledTwoFactorAuthentication();

        return Inertia::render('General/Settings/Security', [
            'twoFactor' => [
                'enabled' => $user->hasEnabledTwoFactorAuthentication(),
                'pending' => $pending,
                'qrCodeSvg' => $pending ? $user->twoFactorQrCodeSvg() : null,
                'setupKey' => $pending ? decrypt($user->two_factor_secret) : null,
                'recoveryCodes' => $user->hasEnabledTwoFactorAuthentication() ? $user->recoveryCodes() : [],
            ],
        ]);
    }

    /**
     * Generate a secret; it only takes effect once confirmed with a code.
     */
    public function enable(Request $request, EnableTwoFactorAuthentication $enable): RedirectResponse
    {
        $enable($request->user('web'), force: true);

        return back();
    }

    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string']]);

        try {
            $confirm($request->user('web'), $request->string('code')->toString());
        } catch (ValidationException $exception) {
            // Fortify reports it in a named error bag; the page reads the default one.
            throw ValidationException::withMessages($exception->errors());
        }

        return back()->with('status', 'two-factor-enabled');
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable): RedirectResponse
    {
        $disable($request->user('web'));

        return back()->with('status', 'two-factor-disabled');
    }

    public function regenerateRecoveryCodes(Request $request, GenerateNewRecoveryCodes $generate): RedirectResponse
    {
        $generate($request->user('web'));

        return back()->with('status', 'recovery-codes-generated');
    }
}
