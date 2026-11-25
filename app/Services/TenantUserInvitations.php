<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use App\Notifications\TenantUserInvited;
use Illuminate\Support\Facades\Password;

/**
 * Tenant user invitations on top of Laravel's password broker: the
 * "invitations" broker (config/auth.php) stores a one-week token in the
 * tenant's password_reset_tokens table, and accepting it sets the password
 * and verifies the email (Modules\General\Http\Controllers\Auth\InvitationController).
 */
class TenantUserInvitations
{
    public const Broker = 'invitations';

    public function send(User $user, ?User $inviter = null): void
    {
        $token = Password::broker(self::Broker)->createToken($user);
        $tenant = tenant();

        $user->notify(new TenantUserInvited(
            link: route('tenant.invitation.accept', ['token' => $token, 'email' => $user->email]),
            workspaceName: $tenant instanceof Tenant ? ($tenant->company_name ?? (string) $tenant->getTenantKey()) : (string) config('app.name'),
            inviterName: $inviter?->name,
        ));
    }

    /**
     * Still waiting for the invitee to set a password.
     */
    public function isPending(User $user): bool
    {
        return $user->email_verified_at === null;
    }
}
