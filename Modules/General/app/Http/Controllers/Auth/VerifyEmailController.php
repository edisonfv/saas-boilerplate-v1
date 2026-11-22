<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the tenant user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if (! $request->user('web')->hasVerifiedEmail()) {
            $request->fulfill();
        }

        return redirect()->intended(route('tenant.dashboard'))->with('status', 'verified');
    }
}
