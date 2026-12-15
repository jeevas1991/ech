<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveUserRequest;
use App\Models\ActivityLog;
use App\Models\Hospital;
use App\Models\User;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Users/Index', [
            'users' => User::query()
                ->with('roles:id,name')
                ->orderBy('name')
                ->get()
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'employeeCode' => $user->employee_code,
                    'designation' => $user->designation,
                    'email' => $user->email,
                    'isActive' => $user->is_active,
                    'hospitalId' => $user->hospital_id,
                    'role' => $user->roles->first()?->name,
                    'lastLoginAt' => $user->last_login_at?->format('d/m/Y H:i'),
                ])
                ->all(),
            'roles' => Role::query()
                ->where('guard_name', 'web')
                ->with('permissions:id,name')
                ->withCount('users')
                ->orderBy('name')
                ->get()
                ->map(fn (Role $role): array => [
                    'name' => $role->name,
                    'permissions' => $role->permissions->pluck('name')->all(),
                    'userCount' => $role->users_count,
                ])
                ->all(),
            'permissionNames' => Permission::query()->where('guard_name', 'web')->orderBy('name')->pluck('name')->all(),
            'protectedRole' => Roles::Admin,
            'hospitals' => Hospital::query()->orderBy('name')->get(['id', 'code', 'name']),
        ]);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::query()->create([
            'name' => $data['name'],
            'username' => $data['username'],
            'employee_code' => $data['employee_code'] ?? null,
            'designation' => $data['designation'] ?? null,
            'hospital_id' => $data['hospital_id'] ?? $request->user()?->hospital_id ?? 1,
            'email' => $data['email'] ?? null,
            'password' => $data['password'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->syncRoles([$data['role']]);

        ActivityLog::record('user.created', $user, ['role' => $data['role']]);

        return back()->with('success', "Account {$user->username} created.");
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $user->fill([
            'name' => $data['name'],
            'username' => $data['username'],
            'employee_code' => $data['employee_code'] ?? null,
            'designation' => $data['designation'] ?? null,
            'hospital_id' => $data['hospital_id'] ?? $user->hospital_id,
            'email' => $data['email'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();
        $user->syncRoles([$data['role']]);

        ActivityLog::record('user.updated', $user, ['role' => $data['role']]);

        return back()->with('success', "Account {$user->username} updated.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->forceFill(['is_active' => false])->save();
        ActivityLog::record('user.deactivated', $user);

        return back()->with('success', "Account {$user->username} deactivated.");
    }
}
