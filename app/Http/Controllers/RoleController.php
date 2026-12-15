<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\Roles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    /**
     * Save the whole role → permissions matrix in one request.
     *
     * The admin role is deliberately immutable: stripping it could lock every
     * account out of access management.
     */
    public function updatePermissions(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'matrix' => ['required', 'array'],
            'matrix.*' => ['array'],
            'matrix.*.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $knownRoles = Role::query()->where('guard_name', 'web')->pluck('name')->all();
        $unknown = array_diff(array_keys($validated['matrix']), $knownRoles);

        if ($unknown !== []) {
            throw ValidationException::withMessages([
                'matrix' => 'Unknown role(s): '.implode(', ', $unknown),
            ]);
        }

        $summary = [];

        foreach ($validated['matrix'] as $roleName => $permissions) {
            if ($roleName === Roles::Admin) {
                continue;
            }

            $role = Role::findByName($roleName, 'web');
            $role->syncPermissions(array_values(array_unique($permissions)));
            $summary[$roleName] = count($role->permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        ActivityLog::record('role.permissions_updated', null, ['roles' => $summary]);

        return back()->with('success', 'Permission matrix saved.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9 _-]+$/'],
            'clone_from' => ['nullable', 'string', Rule::exists('roles', 'name')],
        ]);

        $name = Str::of($data['name'])->trim()->lower()->replace([' ', '-'], '_')->toString();

        if (Role::query()->where('name', $name)->exists()) {
            throw ValidationException::withMessages(['name' => 'A role with this name already exists.']);
        }

        $role = Role::create(['name' => $name, 'guard_name' => 'web']);

        if (! empty($data['clone_from'])) {
            $source = Role::findByName($data['clone_from'], 'web');
            $role->syncPermissions($source->permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        ActivityLog::record('role.created', $role, [
            'name' => $role->name,
            'cloned_from' => $data['clone_from'] ?? null,
        ]);

        return back()->with('success', "Role {$role->name} created.");
    }

    public function storePermission(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9_]+(\.[a-z0-9_]+)+$/'],
        ]);

        if (Permission::query()->where('name', $data['name'])->exists()) {
            throw ValidationException::withMessages(['name' => 'That permission already exists.']);
        }

        $permission = Permission::create(['name' => $data['name'], 'guard_name' => 'web']);

        // Admin is always granted every permission, including new ones.
        Role::findByName(Roles::Admin, 'web')->givePermissionTo($permission);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        ActivityLog::record('permission.created', $permission, ['name' => $permission->name]);

        return back()->with('success', "Permission {$permission->name} created.");
    }
}
