<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_change_their_own_password(): void
    {
        $user = $this->frontDesk();

        $this->actingAs($user)
            ->post('/password', [
                'current_password' => 'password',
                'password' => 'NewSecret2026',
                'password_confirmation' => 'NewSecret2026',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewSecret2026', $user->fresh()->password));
        $this->assertDatabaseHas('activity_logs', ['action' => 'user.password_changed', 'user_id' => $user->id]);
    }

    public function test_the_current_password_must_match(): void
    {
        $user = $this->frontDesk();
        $before = $user->password;

        $this->actingAs($user)
            ->post('/password', [
                'current_password' => 'not-my-password',
                'password' => 'NewSecret2026',
                'password_confirmation' => 'NewSecret2026',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertSame($before, $user->fresh()->password);
    }

    public function test_the_confirmation_must_match_and_be_long_enough(): void
    {
        $user = $this->frontDesk();

        $this->actingAs($user)
            ->post('/password', [
                'current_password' => 'password',
                'password' => 'NewSecret2026',
                'password_confirmation' => 'Different2026',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->post('/password', [
                'current_password' => 'password',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_the_new_password_cannot_equal_the_current_one(): void
    {
        $this->actingAs($this->frontDesk())
            ->post('/password', [
                'current_password' => 'password',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_a_changed_password_is_what_they_sign_in_with(): void
    {
        $user = $this->frontDesk();

        $this->actingAs($user)->post('/password', [
            'current_password' => 'password',
            'password' => 'BrandNew2026',
            'password_confirmation' => 'BrandNew2026',
        ]);

        auth()->logout();

        $this->post('/login', ['username' => $user->username, 'password' => 'BrandNew2026'])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_guests_cannot_change_a_password(): void
    {
        $this->post('/password', [
            'current_password' => 'password',
            'password' => 'NewSecret2026',
            'password_confirmation' => 'NewSecret2026',
        ])->assertRedirect('/login');
    }
}
