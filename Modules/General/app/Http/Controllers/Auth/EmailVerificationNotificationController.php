<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Resend the tenant user's email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user('web')->hasVerifiedEmail()) {
            return redirect()->route('tenant.dashboard');
        }

        $request->user('web')->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
