<?php

namespace App\Enums;

use Spatie\Enum\Laravel\Enum;

/**
 * What an entry of the platform audit trail records (see App\Models\AuditLog).
 *
 * @method static self StaffLoggedIn()
 * @method static self StaffCreated()
 * @method static self StaffRolesUpdated()
 * @method static self StaffAccountDeleted()
 * @method static self StaffTwoFactorEnabled()
 * @method static self StaffTwoFactorDisabled()
 * @method static self StaffRecoveryCodesRegenerated()
 * @method static self RoleCreated()
 * @method static self RoleUpdated()
 * @method static self RoleDeleted()
 * @method static self TenantCreated()
 * @method static self TenantUpdated()
 * @method static self TenantSuspended()
 * @method static self TenantReactivated()
 * @method static self TenantDeleted()
 * @method static self SubscriptionRenewed()
 * @method static self PlanChangeRequested()
 * @method static self PlanChangeCancelled()
 * @method static self AddonRequested()
 * @method static self AddonApproved()
 * @method static self AddonRejected()
 * @method static self AddonCancelled()
 * @method static self ImpersonationStarted()
 * @method static self ImpersonationEnded()
 */
final class AuditEvent extends Enum
{
    /**
     * Display labels for the frontend. Never compare against these — use
     * ->equals()/->value for that. Labels are for presentation only.
     *
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return [
            'StaffLoggedIn' => 'Inicio de sesión del staff',
            'StaffCreated' => 'Staff registrado',
            'StaffRolesUpdated' => 'Roles del staff actualizados',
            'StaffAccountDeleted' => 'Cuenta del staff eliminada',
            'StaffTwoFactorEnabled' => '2FA activado',
            'StaffTwoFactorDisabled' => '2FA desactivado',
            'StaffRecoveryCodesRegenerated' => 'Códigos de recuperación regenerados',
            'RoleCreated' => 'Rol creado',
            'RoleUpdated' => 'Rol actualizado',
            'RoleDeleted' => 'Rol eliminado',
            'TenantCreated' => 'Tenant creado',
            'TenantUpdated' => 'Datos del tenant actualizados',
            'TenantSuspended' => 'Tenant suspendido',
            'TenantReactivated' => 'Tenant reactivado',
            'TenantDeleted' => 'Tenant eliminado',
            'SubscriptionRenewed' => 'Suscripción renovada',
            'PlanChangeRequested' => 'Cambio de plan',
            'PlanChangeCancelled' => 'Cambio de plan cancelado',
            'AddonRequested' => 'Add-on solicitado',
            'AddonApproved' => 'Add-on activado',
            'AddonRejected' => 'Solicitud de add-on rechazada',
            'AddonCancelled' => 'Add-on cancelado',
            'ImpersonationStarted' => 'Suplantación iniciada',
            'ImpersonationEnded' => 'Suplantación terminada',
        ];
    }
}
