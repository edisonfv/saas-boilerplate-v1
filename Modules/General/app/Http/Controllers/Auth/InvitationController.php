<?php

namespace Modules\General\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TenantUserInvitations;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Modules\General\Http\Requests\AcceptInvitationRequest;

/**
 * An invited tenant user sets their password from the emailed link (see
 * App\Services\TenantUserInvitations), which also verifies their email,
 * and lands logged in on the dashboard.
 */
class InvitationController extends Controller
{
    public function create(Request $request): Response
    {
        return Inertia::render('General/Auth/AcceptInvitation', [
            'email' => $request->string('email')->toString(),
            'token' => $request->route('token'),
        ]);
    }

    public function store(AcceptInvitationRequest $request): RedirectResponse
    {
        $acceptedUser = null;

        $status = Password::broker(TenantUserInvitations::Broker)->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use (&$acceptedUser): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ]);

                if ($user->markEmailAsVerified()) {
                    event(new Verified($user));
                }

                $acceptedUser = $user;
            }
        );

        if ($status !== Password::PASSWORD_RESET || ! $acceptedUser instanceof User) {
            throw ValidationException::withMessages([
                'email' => 'El enlace de invitación no es válido o ya expiró. Pide que te lo reenvíen.',
            ]);
        }

        Auth::guard('web')->login($acceptedUser);
        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard')->with('status', 'invitation-accepted');
    }
}
