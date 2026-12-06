<?php

namespace Modules\Central\Http\Controllers;

use App\Enums\AuditEvent;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Audit\AuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Central\Http\Requests\StoreRoleRequest;
use Modules\Central\Http\Requests\UpdateRoleRequest;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        $roles = QueryBuilder::for(Role::where('guard_name', 'central'))
            ->allowedFilters(AllowedFilter::partial('search', 'name'))
            ->allowedSorts('name', 'created_at')
            ->defaultSort('name')
            ->withCount(['permissions', 'users'])
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions_count' => $role->permissions_count,
                'users_count' => $role->users_count,
                'is_protected' => $role->name === 'super-admin',
            ]);

        return Inertia::render('Central/Roles/Index', [
            'roles' => $roles,
            'stats' => [
                'total' => Role::where('guard_name', 'central')->count(),
                'totalPermissions' => Permission::where('guard_name', 'central')->count(),
            ],
            'can' => [
                'create' => $request->user()->can('central.roles.create'),
                'update' => $request->user()->can('central.roles.update'),
                'delete' => $request->user()->can('central.roles.delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Central/Roles/Create', [
            'permissions' => $this->groupedPermissions(),
        ]);
    }

    public function store(StoreRoleRequest $request, AuditTrail $audit): RedirectResponse
    {
        $role = DB::transaction(function () use ($request): Role {
            $role = Role::create(['name' => $request->string('name')->toString(), 'guard_name' => 'central']);
            $role->syncPermissions($request->input('permissions', []));

            return $role;
        });

        $audit->record(AuditEvent::RoleCreated(), $role, [
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name')->all(),
        ]);

        return redirect()->route('central.roles.index')->with('status', 'role-created');
    }

    public function edit(Role $role): Response
    {
        abort_if($role->guard_name !== 'central', 404);
        abort_if($role->name === 'super-admin', 403, 'El rol super-admin no puede modificarse.');

        return Inertia::render('Central/Roles/Edit', [
            'permissions' => $this->groupedPermissions(),
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
            ],
            'assigned_permission_ids' => $role->permissions->pluck('id'),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role, AuditTrail $audit): RedirectResponse
    {
        abort_if($role->guard_name !== 'central', 404);
        abort_if($role->name === 'super-admin', 403, 'El rol super-admin no puede modificarse.');

        $previousName = $role->name;
        $previousPermissions = $role->permissions->pluck('name');

        DB::transaction(function () use ($request, $role): void {
            $role->update(['name' => $request->string('name')->toString()]);
            $role->syncPermissions($request->input('permissions', []));
        });

        $permissions = $role->refresh()->permissions->pluck('name');

        $audit->record(AuditEvent::RoleUpdated(), $role, array_filter([
            'name' => $role->name,
            'previous_name' => $previousName !== $role->name ? $previousName : null,
            'granted' => $permissions->diff($previousPermissions)->values()->all(),
            'revoked' => $previousPermissions->diff($permissions)->values()->all(),
        ], fn ($value): bool => $value !== null && $value !== []));

        return redirect()->route('central.roles.index')->with('status', 'role-updated');
    }

    public function destroy(Role $role, AuditTrail $audit): RedirectResponse
    {
        abort_if($role->guard_name !== 'central', 404);
        abort_if($role->name === 'super-admin', 403, 'El rol super-admin no puede eliminarse.');

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'No puedes eliminar un rol asignado a usuarios.']);
        }

        $audit->record(AuditEvent::RoleDeleted(), $role, ['name' => $role->name]);

        $role->delete();

        return redirect()->route('central.roles.index')->with('status', 'role-deleted');
    }

    /**
     * @return array<int, array{group: string, items: array<int, array{id: string, name: string, label: string}>}>
     */
    private function groupedPermissions(): array
    {
        return Permission::where('guard_name', 'central')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission) => explode('.', $permission->name)[1] ?? $permission->name)
            ->map(fn ($permissions, string $group) => [
                'group' => $group,
                'items' => $permissions->map(fn (Permission $permission) => [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'label' => $permission->label ?? $permission->name,
                ])->values(),
            ])
            ->values()
            ->all();
    }
}
