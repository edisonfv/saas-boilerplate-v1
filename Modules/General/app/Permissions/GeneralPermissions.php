<?php

namespace Modules\General\Permissions;

use App\Enums\Action;

/**
 * Declares the permission catalog for the General module — login, dashboard,
 * user management and role management, the baseline every tenant has
 * regardless of plan. Same shape as
 * Modules\Central\Permissions\CentralPermissions, consumed by a seeder that
 * populates the module_permissions catalog (blueprint), which
 * App\Services\TenantModulePermissionSyncer then uses to seed real
 * permissions into each tenant's own database.
 */
final class GeneralPermissions
{
    /**
     * @return array<string, array{label: string, actions: Action[], special?: array<string, string>}>
     */
    public static function resources(): array
    {
        return [
            // "Create" invites a user by email (they set their own password);
            // "Delete" removes them from the workspace.
            'users' => [
                'label' => 'Usuarios',
                'actions' => [Action::View(), Action::Create(), Action::Update(), Action::Delete()],
            ],
            'roles' => [
                'label' => 'Roles',
                'actions' => [Action::View(), Action::Create(), Action::Update(), Action::Delete()],
            ],
            // "Update" requests, withdraws and cancels add-ons; activation
            // stays with central staff once the payment is confirmed.
            'billing' => [
                'label' => 'Suscripción y add-ons',
                'actions' => [Action::View(), Action::Update()],
            ],
        ];
    }
}
