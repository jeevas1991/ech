<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Roles;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_is_reachable_for_guests(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_guests_are_redirected_from_the_board(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_a_user_can_sign_in_with_username_and_password(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create([
            'username' => 'clerk',
            'password' => 'Secret@123',
        ]);
        $user->assignRole(Roles::FrontDesk);

        $response = $this->post('/login', [
            'username' => 'clerk',
            'password' => 'Secret@123',
            'remember' => true,
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.login']);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        User::factory()->create(['username' => 'clerk', 'password' => 'Secret@123']);

        $this->post('/login', ['username' => 'clerk', 'password' => 'wrong'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_inactive_accounts_cannot_sign_in(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        User::factory()->inactive()->create(['username' => 'retired', 'password' => 'Secret@123']);

        $this->post('/login', ['username' => 'retired', 'password' => 'Secret@123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_a_user_can_sign_out(): void
    {
        $user = $this->admin();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.logout']);
    }
}
