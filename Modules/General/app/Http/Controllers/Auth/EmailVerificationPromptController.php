<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmailVerificationPromptController extends Controller
{
    /**
     * Show the tenant email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|Response
    {
        return $request->user('web')->hasVerifiedEmail()
            ? redirect()->route('tenant.dashboard')
            : Inertia::render('General/Auth/VerifyEmail', ['status' => $request->session()->get('status')]);
    }
}
