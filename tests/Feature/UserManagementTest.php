<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ward;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_create_an_account_with_a_role(): void
    {
        $this->actingAs($this->admin())
            ->post('/users', [
                'name' => 'New Clerk',
                'username' => 'clerk2',
                'designation' => 'Admission desk',
                'role' => Roles::FrontDesk,
                'password' => 'Password@123',
                'is_active' => true,
            ])
            ->assertSessionHasNoErrors();

        $user = User::query()->where('username', 'clerk2')->firstOrFail();
        $this->assertTrue($user->hasRole(Roles::FrontDesk));
        $this->assertDatabaseHas('activity_logs', ['action' => 'user.created']);
    }

    public function test_an_admin_can_change_a_role_and_reset_a_password(): void
    {
        $user = $this->userWithRole(Roles::Viewer, ['username' => 'viewer1']);

        $this->actingAs($this->admin())
            ->put("/users/{$user->id}", [
                'name' => $user->name,
                'username' => 'viewer1',
                'role' => Roles::Ward,
                'password' => 'BrandNew@123',
                'is_active' => true,
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertTrue($user->hasRole(Roles::Ward));
        $this->assertTrue(Hash::check('BrandNew@123', $user->password));
    }

    public function test_non_admins_cannot_manage_accounts(): void
    {
        $this->actingAs($this->frontDesk())->get('/users')->assertForbidden();
        $this->actingAs($this->wardNurse())->get('/users')->assertForbidden();
    }

    public function test_an_admin_cannot_deactivate_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete("/users/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_deactivating_blocks_sign_in(): void
    {
        $user = $this->userWithRole(Roles::Viewer, ['username' => 'temp', 'password' => 'Password@123']);

        $this->actingAs($this->admin())->delete("/users/{$user->id}");
        $this->assertFalse($user->fresh()->is_active);

        $this->post('/logout');

        $this->post('/login', ['username' => 'temp', 'password' => 'Password@123'])
            ->assertSessionHasErrors('username');
    }

    public function test_masters_can_be_managed_by_admins(): void
    {
        $ward = Ward::factory()->create(['code' => 'SW']);

        $this->actingAs($this->admin())
            ->post('/masters/beds', ['ward_id' => $ward->id, 'code' => 'e11'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('beds', ['code' => 'E11']);

        $this->actingAs($this->admin())
            ->get('/masters/wards')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Masters/Wards')
                ->has('rows', 1)
                ->where('rows.0.code', 'SW'));
    }

    public function test_non_admins_cannot_reach_masters(): void
    {
        $this->actingAs($this->frontDesk())->get('/masters/wards')->assertForbidden();
    }

    public function test_the_activity_log_is_admin_only(): void
    {
        $this->actingAs($this->admin())->get('/audit')->assertOk();
        $this->actingAs($this->wardNurse())->get('/audit')->assertForbidden();
    }
}
