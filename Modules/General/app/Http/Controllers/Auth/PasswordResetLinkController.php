<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;
use Inertia\Response;
use Modules\General\Http\Requests\PasswordResetLinkRequest;

class PasswordResetLinkController extends Controller
{
    /**
     * Show the tenant forgot-password page.
     */
    public function create(): Response
    {
        return Inertia::render('General/Auth/ForgotPassword');
    }

    /**
     * Send a reset link through the tenant's "users" broker. The answer is
     * the same whether the email exists or not, so the form cannot be used
     * to discover who the tenant's users are.
     */
    public function store(PasswordResetLinkRequest $request): RedirectResponse
    {
        Password::broker('users')->sendResetLink($request->only('email'));

        return back()->with('status', 'reset-link-sent');
    }
}
