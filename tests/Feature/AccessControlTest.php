<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Support\Permissions;
use App\Support\Roles;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_permissions_can_be_ticked_and_saved(): void
    {
        $ward = Role::findByName(Roles::Ward, 'web');

        $this->actingAs($this->admin())
            ->put('/roles/permissions', [
                'matrix' => [
                    $ward->name => [Permissions::AdmissionsView, Permissions::ReportsView],
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->assertEqualsCanonicalizing(
            [Permissions::AdmissionsView, Permissions::ReportsView],
            $ward->fresh()->permissions->pluck('name')->all(),
        );
        $this->assertDatabaseHas('activity_logs', ['action' => 'role.permissions_updated']);
    }

    public function test_the_admin_role_cannot_be_stripped(): void
    {
        $adminRole = Role::findByName(Roles::Admin, 'web');

        $this->actingAs($this->admin())
            ->put('/roles/permissions', [
                'matrix' => [$adminRole->name => []],
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            count(Permissions::all()),
            $adminRole->fresh()->permissions()->count(),
        );
    }

    public function test_unknown_roles_and_permissions_are_rejected(): void
    {
        $this->actingAs($this->admin())
            ->put('/roles/permissions', ['matrix' => ['ghost_role' => []]])
            ->assertSessionHasErrors('matrix');

        $this->actingAs($this->admin())
            ->put('/roles/permissions', ['matrix' => [Roles::Ward => ['not.a.real.permission']]])
            ->assertSessionHas('errors');
    }

    public function test_a_role_can_be_added_empty(): void
    {
        $this->actingAs($this->admin())
            ->post('/roles', ['name' => 'Billing Desk'])
            ->assertSessionHasNoErrors();

        $role = Role::findByName('billing_desk', 'web');
        $this->assertSame(0, $role->permissions()->count());
        $this->assertDatabaseHas('activity_logs', ['action' => 'role.created']);
    }

    public function test_a_role_can_be_added_by_copying_another(): void
    {
        $this->actingAs($this->admin())
            ->post('/roles', ['name' => 'senior_viewer', 'clone_from' => Roles::Viewer])
            ->assertSessionHasNoErrors();

        $role = Role::findByName('senior_viewer', 'web');
        $source = Role::findByName(Roles::Viewer, 'web');

        $this->assertEqualsCanonicalizing(
            $source->permissions->pluck('name')->all(),
            $role->permissions->pluck('name')->all(),
        );
    }

    public function test_a_duplicate_role_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/roles', ['name' => Roles::Ward])
            ->assertSessionHasErrors('name');
    }

    public function test_a_permission_can_be_added_and_is_granted_to_admin(): void
    {
        $this->actingAs($this->admin())
            ->post('/permissions', ['name' => 'reports.export'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('permissions', ['name' => 'reports.export']);
        $this->assertTrue(Role::findByName(Roles::Admin, 'web')->hasPermissionTo('reports.export'));
        $this->assertDatabaseHas('activity_logs', ['action' => 'permission.created']);
    }

    public function test_permission_names_are_validated(): void
    {
        $this->actingAs($this->admin())
            ->post('/permissions', ['name' => 'Bad Name'])
            ->assertSessionHasErrors('name');

        Permission::create(['name' => 'reports.export', 'guard_name' => 'web']);

        $this->actingAs($this->admin())
            ->post('/permissions', ['name' => 'reports.export'])
            ->assertSessionHasErrors('name');
    }

    public function test_only_users_managers_can_edit_access(): void
    {
        $this->actingAs($this->frontDesk())
            ->put('/roles/permissions', ['matrix' => [Roles::Ward => []]])
            ->assertForbidden();

        $this->actingAs($this->frontDesk())
            ->post('/roles', ['name' => 'sneaky'])
            ->assertForbidden();

        $this->actingAs($this->frontDesk())
            ->post('/permissions', ['name' => 'sneaky.one'])
            ->assertForbidden();
    }

    public function test_reseeding_does_not_overwrite_edited_permissions(): void
    {
        $ward = Role::findByName(Roles::Ward, 'web');
        $ward->syncPermissions([Permissions::AdmissionsView]);

        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertEqualsCanonicalizing(
            [Permissions::AdmissionsView],
            $ward->fresh()->permissions->pluck('name')->all(),
        );
        $this->assertSame(count(Permissions::all()), Role::findByName(Roles::Admin, 'web')->permissions()->count());
    }
}
