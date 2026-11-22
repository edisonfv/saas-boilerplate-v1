<?php

namespace Modules\General\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\General\Http\Requests\UpdatePasswordRequest;
use Modules\General\Http\Requests\UpdateProfileRequest;

/**
 * The tenant user's own profile: name, email and password. Two-factor
 * authentication lives on the password-confirmed security page
 * (SecurityController).
 */
class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user('web');

        return Inertia::render('General/Settings/Profile', [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'two_factor_enabled' => $user->hasEnabledTwoFactorAuthentication(),
                'photo' => $user->imageUrl(),
            ],
        ]);
    }

    /**
     * A new email has to be verified again before the workspace opens.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user('web');

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
            $user->save();
            $user->sendEmailVerificationNotification();

            return redirect()->route('tenant.verification.notice')->with('status', 'verification-link-sent');
        }

        $user->save();

        return back()->with('status', 'profile-updated');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user('web')->update([
            'password' => $request->string('password')->toString(),
        ]);

        return back()->with('status', 'password-updated');
    }
}
