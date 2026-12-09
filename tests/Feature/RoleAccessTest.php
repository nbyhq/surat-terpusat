<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::create([
            'name' => 'Operator Pengujian',
            'username' => 'operator',
            'email' => 'operator@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));

        $this->get('/operator/dashboard')
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_to_operator_dashboard(): void
    {
        $operator = $this->createUser();

        $this->actingAs($operator)
            ->get('/')
            ->assertRedirect(route('operator.dashboard'));
    }

    public function test_authenticated_user_can_access_operator_dashboard(): void
    {
        $operator = $this->createUser();

        $this->actingAs($operator)
            ->get(route('operator.dashboard'))
            ->assertOk()
            ->assertSee('Surat & Paket')
            ->assertSee('Catat Kiriman')
            ->assertSee(route('operator.incoming-items.create'));
    }

    public function test_operator_can_open_intake_form(): void
    {
        $operator = $this->createUser();

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.create'))
            ->assertOk()
            ->assertSee('Informasi Kiriman')
            ->assertSee('Informasi Penerima')
            ->assertSee('name="sender_name"', false)
            ->assertSee('name="employee_nipeg"', false)
            ->assertSee('name="tenant_id"', false);
    }

    public function test_user_can_logout(): void
    {
        $operator = $this->createUser();

        $this->actingAs($operator)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
