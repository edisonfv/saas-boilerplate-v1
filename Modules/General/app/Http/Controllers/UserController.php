<?php

namespace Modules\General\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantEntitlements;
use App\Services\TenantLimitGuard;
use App\Services\TenantUserInvitations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Modules\General\Http\Requests\StoreUserRequest;
use Modules\General\Http\Requests\UpdateUserRolesRequest;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UserController extends Controller
{
    public function index(Request $request, TenantUserInvitations $invitations): Response
    {
        $users = QueryBuilder::for(User::query())
            ->allowedFilters(
                AllowedFilter::partial('search', 'name'),
                AllowedFilter::partial('email', 'email'),
            )
            ->allowedSorts('name', 'email', 'created_at')
            ->defaultSort('name')
            ->with(['roles:id,name', 'image'])
            ->paginate(15)
            ->withQueryString()
            ->through(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->imageUrl(),
                'roles' => $user->roles->pluck('name'),
                'invitation_pending' => $invitations->isPending($user),
                'is_self' => $user->is($request->user()),
            ]);

        return Inertia::render('General/Users/Index', [
            'users' => $users,
            'stats' => [
                'total' => User::count(),
                'owners' => User::role('owner')->count(),
            ],
            'seats' => $this->seats(),
            'can' => [
                'create' => $request->user()->can('tenant.users.create'),
                'update' => $request->user()->can('tenant.users.update'),
                'delete' => $request->user()->can('tenant.users.delete'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('General/Users/Create', [
            'roles' => Role::where('guard_name', 'web')->orderBy('name')->get(['id', 'name']),
            'seats' => $this->seats(),
        ]);
    }

    /**
     * Invite a user: they get an email to set their own password. The plan's
     * "users" limit caps how many users the workspace may have.
     */
    public function store(StoreUserRequest $request, TenantLimitGuard $limits, TenantUserInvitations $invitations): RedirectResponse
    {
        $tenant = tenant();

        if ($tenant instanceof Tenant && ! $limits->allows($tenant, 'users', User::count())) {
            throw ValidationException::withMessages([
                'email' => 'Alcanzaste el máximo de usuarios de tu plan.',
            ]);
        }

        $user = (new User)->forceFill([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            // Unusable until the invitee sets their own from the email.
            'password' => Str::random(64),
        ]);
        $user->save();
        $user->syncRoles($request->input('roles', []));

        $invitations->send($user, $request->user());

        return redirect()->route('tenant.users.index')->with('status', 'user-invited');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('General/Users/Edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'roles' => Role::where('guard_name', 'web')->orderBy('name')->get(['id', 'name']),
            'assigned_role_ids' => $user->roles->pluck('id'),
        ]);
    }

    public function update(UpdateUserRolesRequest $request, User $user): RedirectResponse
    {
        $requestedRoleIds = $request->input('roles', []);

        $canUpdate = DB::transaction(function () use ($requestedRoleIds, $user): bool {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $owner = Role::where('name', 'owner')->where('guard_name', 'web')->lockForUpdate()->first();
            $keepsOwner = $owner !== null && in_array($owner->id, $requestedRoleIds, true);

            if ($lockedUser->hasRole('owner') && ! $keepsOwner
                && ! User::role('owner')->where('id', '!=', $lockedUser->id)->exists()) {
                return false;
            }

            $lockedUser->syncRoles($requestedRoleIds);

            return true;
        }, attempts: 3);

        if (! $canUpdate) {
            return back()->withErrors(['roles' => 'No puedes quitar el rol owner al ultimo propietario.']);
        }

        return redirect()->route('tenant.users.index')->with('status', 'user-updated');
    }

    public function resendInvitation(Request $request, User $user, TenantUserInvitations $invitations): RedirectResponse
    {
        $invitations->send($user, $request->user());

        return back()->with('status', 'invitation-resent');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('tenant.users.index')->with('status', 'user-deleted');
    }

    /**
     * @return array{used: int, limit: int|null}
     */
    private function seats(): array
    {
        $tenant = tenant();

        return [
            'used' => User::count(),
            'limit' => $tenant instanceof Tenant ? (app(TenantEntitlements::class)->effectiveLimits($tenant)['users'] ?? null) : null,
        ];
    }
}
