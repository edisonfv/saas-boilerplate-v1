<?php

namespace App\Policies;

use App\Models\User;
use App\Services\TenantUserInvitations;
use Illuminate\Auth\Access\Response;

/**
 * What a tenant admin may do to a specific user of the same workspace. The
 * "tenant.users.*" permissions (route middleware) answer whether the
 * feature may be used at all; this answers whether *this* user can be touched.
 */
class UserPolicy
{
    public function __construct(private TenantUserInvitations $invitations) {}

    public function delete(User $actor, User $user): Response
    {
        if ($actor->is($user)) {
            return Response::deny('No puedes eliminar tu propio usuario.');
        }

        if ($user->hasRole('owner') && ! User::role('owner')->whereKeyNot($user->getKey())->exists()) {
            return Response::deny('No puedes eliminar al último propietario.');
        }

        return Response::allow();
    }

    public function resendInvitation(User $actor, User $user): Response
    {
        return $this->invitations->isPending($user)
            ? Response::allow()
            : Response::deny('El usuario ya aceptó la invitación.');
    }
}
