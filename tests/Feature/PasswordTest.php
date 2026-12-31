<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    private function operator(): User
    {
        return User::factory()->create(['password' => 'password-lama', 'is_active' => true]);
    }

    public function test_operator_dapat_mengganti_password(): void
    {
        $user = $this->operator();

        $this->actingAs($user)->get('/operator/password')->assertOk();

        $this->actingAs($user)->put('/operator/password', [
            'current_password' => 'password-lama',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect('/operator/password')->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.password_changed']);
    }

    public function test_password_lama_salah_ditolak(): void
    {
        $user = $this->operator();

        $this->actingAs($user)->put('/operator/password', [
            'current_password' => 'salah-sekali',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_konfirmasi_harus_cocok(): void
    {
        $this->actingAs($this->operator())->put('/operator/password', [
            'current_password' => 'password-lama',
            'password' => 'password-baru',
            'password_confirmation' => 'berbeda-sekali',
        ])->assertSessionHasErrors('password');
    }
}
