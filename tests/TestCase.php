<?php

namespace Tests;

use App\Models\User;
use App\Support\Roles;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Create a user with the given role and a known password.
     */
    protected function userWithRole(string $role, array $attributes = []): User
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create($attributes);
        $user->assignRole($role);

        return $user->fresh();
    }

    protected function admin(): User
    {
        return $this->userWithRole(Roles::Admin);
    }

    protected function frontDesk(): User
    {
        return $this->userWithRole(Roles::FrontDesk);
    }

    protected function wardNurse(): User
    {
        return $this->userWithRole(Roles::Ward);
    }
}
