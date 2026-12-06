<?php

namespace Modules\Central\Http\Controllers;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use App\Services\Audit\AuditTrail;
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
 * The staff member's own two-factor authentication settings, built on
 * Laravel Fortify's actions (the same ones tenant users use). Every route
 * here sits behind "password.confirm", since it shows the secret and the
 * recovery codes; each change lands in the audit trail.
 */
class SecurityController extends Controller
{
    public function edit(Request $request): Response
    {
        /** @var CentralUser $user */
        $user = $request->user('central');

        $pending = $user->two_factor_secret !== null && ! $user->hasEnabledTwoFactorAuthentication();

        return Inertia::render('Central/Profile/Security', [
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
        $enable($request->user('central'), force: true);

        return back();
    }

    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm, AuditTrail $audit): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string']]);

        try {
            $confirm($request->user('central'), $request->string('code')->toString());
        } catch (ValidationException $exception) {
            // Fortify reports it in a named error bag; the page reads the default one.
            throw ValidationException::withMessages($exception->errors());
        }

        $audit->record(AuditEvent::StaffTwoFactorEnabled(), $request->user('central'));

        return back()->with('status', 'two-factor-enabled');
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable, AuditTrail $audit): RedirectResponse
    {
        $disable($request->user('central'));

        $audit->record(AuditEvent::StaffTwoFactorDisabled(), $request->user('central'));

        return back()->with('status', 'two-factor-disabled');
    }

    public function regenerateRecoveryCodes(Request $request, GenerateNewRecoveryCodes $generate, AuditTrail $audit): RedirectResponse
    {
        $generate($request->user('central'));

        $audit->record(AuditEvent::StaffRecoveryCodesRegenerated(), $request->user('central'));

        return back()->with('status', 'recovery-codes-generated');
    }
}
