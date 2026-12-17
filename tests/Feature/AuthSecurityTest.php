<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get('/operator/dashboard')
            ->assertOk();

        $user->update(['is_active' => false]);

        $this->get('/operator/dashboard')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->create(['username' => 'operator']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['username' => 'operator', 'password' => 'salah'])
                ->assertSessionHasErrors('username');
        }

        $this->post('/login', ['username' => 'operator', 'password' => 'salah'])
            ->assertStatus(429);
    }

    public function test_failed_login_is_recorded_in_activity_log(): void
    {
        $this->post('/login', ['username' => 'tidak-ada', 'password' => 'salah']);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'auth.login_failed',
            'user_id' => null,
        ]);
    }
}
