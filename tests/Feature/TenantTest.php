<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    private function loginOperator(): User
    {
        $user = User::factory()->create([
            'is_active' => true,
        ]);

        $this->actingAs($user);

        return $user;
    }

    private function tenantData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Tenant Pengujian',
            'location' => 'Gedung A Lantai 2',
            'pic_name' => 'PIC Pengujian',
            'pic_whatsapp' => '081234567890',
            'pic_email' => 'pic@example.test',
            'is_active' => '1',
        ], $overrides);
    }

    private function createTenant(array $overrides = []): Tenant
    {
        return Tenant::create($this->tenantData($overrides));
    }

    public function test_guest_cannot_access_tenant_pages(): void
    {
        $this->get(route('operator.tenants.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.tenants.create'))
            ->assertRedirect(route('login'));
    }

    public function test_operator_can_view_tenant_list(): void
    {
        $this->loginOperator();
        $this->createTenant();

        $this->get(route('operator.tenants.index'))
            ->assertOk()
            ->assertSeeText('Tenant Pengujian');
    }

    public function test_operator_can_create_tenant(): void
    {
        $this->loginOperator();

        $response = $this->post(
            route('operator.tenants.store'),
            $this->tenantData()
        );

        $tenant = Tenant::where('name', 'Tenant Pengujian')->firstOrFail();

        $response->assertRedirect(
            route('operator.tenants.show', $tenant)
        );

        $this->assertDatabaseHas('tenants', [
            'name' => 'Tenant Pengujian',
            'location' => 'Gedung A Lantai 2',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'tenant.created',
            'subject_id' => $tenant->id,
        ]);
    }

    public function test_tenant_requires_name_location_and_pic_name(): void
    {
        $this->loginOperator();

        $this->from(route('operator.tenants.create'))
            ->post(route('operator.tenants.store'), [
                'name' => '',
                'location' => '',
                'pic_name' => '',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors([
                'name',
                'location',
                'pic_name',
            ]);
    }

    public function test_operator_can_view_tenant_detail_and_edit_form(): void
    {
        $this->loginOperator();

        $tenant = $this->createTenant();

        $this->get(route('operator.tenants.show', $tenant))
            ->assertOk()
            ->assertSeeText('Tenant Pengujian');

        $this->get(route('operator.tenants.edit', $tenant))
            ->assertOk()
            ->assertSeeText('Edit Tenant');
    }

    public function test_operator_can_update_tenant(): void
    {
        $this->loginOperator();

        $tenant = $this->createTenant();

        $response = $this->put(
            route('operator.tenants.update', $tenant),
            $this->tenantData([
                'name' => 'Tenant Diperbarui',
                'location' => 'Gedung C Lantai 4',
                'is_active' => '0',
            ])
        );

        $response->assertRedirect(
            route('operator.tenants.show', $tenant)
        );

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'name' => 'Tenant Diperbarui',
            'location' => 'Gedung C Lantai 4',
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'tenant.updated',
            'subject_id' => $tenant->id,
        ]);
    }

    public function test_operator_can_search_and_filter_tenants(): void
    {
        $this->loginOperator();

        $this->createTenant([
            'name' => 'Unit Uji Aurora',
            'is_active' => true,
        ]);

        $this->createTenant([
            'name' => 'Unit Uji Cendana',
            'is_active' => false,
        ]);

        $this->get(route('operator.tenants.index', [
            'search' => 'Unit Uji Aurora',
        ]))
            ->assertOk()
            ->assertSeeText('Unit Uji Aurora')
            ->assertDontSeeText('Unit Uji Cendana');

        $this->get(route('operator.tenants.index', [
            'status' => 'inactive',
        ]))
            ->assertOk()
            ->assertSeeText('Unit Uji Cendana')
            ->assertDontSeeText('Unit Uji Aurora');
    }

    public function test_operator_can_soft_delete_tenant(): void
    {
        $this->loginOperator();

        $tenant = $this->createTenant();

        $this->delete(route('operator.tenants.destroy', $tenant))
            ->assertRedirect(route('operator.tenants.index'));

        $this->assertSoftDeleted('tenants', [
            'id' => $tenant->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'tenant.deleted',
            'subject_id' => $tenant->id,
        ]);
    }


    public function test_tenant_whatsapp_is_normalized_to_indonesia_country_code_and_displayed(): void
    {
        $this->loginOperator();

        $response = $this->post(
            route('operator.tenants.store'),
            $this->tenantData(['pic_whatsapp' => '081234567890'])
        );

        $tenant = Tenant::where('name', 'Tenant Pengujian')->firstOrFail();

        $response->assertRedirect(route('operator.tenants.show', $tenant));

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'pic_whatsapp' => '+6281234567890',
        ]);

        $this->assertSame('+62 81234567890', $tenant->pic_whatsapp);

        $this->get(route('operator.tenants.index'))
            ->assertOk()
            ->assertSeeText('+62 81234567890');
    }

    public function test_tenant_whatsapp_allows_at_most_12_digits_after_country_code(): void
    {
        $this->loginOperator();

        // +62 plus 12 national digits = 14 digits in total (excluding the + sign).
        $this->post(
            route('operator.tenants.store'),
            $this->tenantData(['pic_whatsapp' => '812345678901'])
        )->assertRedirect();

        $this->assertDatabaseHas('tenants', [
            'pic_whatsapp' => '+62812345678901',
        ]);

        // A 13th national digit would exceed the application's 14-digit limit.
        $this->from(route('operator.tenants.create'))
            ->post(
                route('operator.tenants.store'),
                $this->tenantData(['pic_whatsapp' => '8123456789012'])
            )
            ->assertSessionHasErrors(['pic_whatsapp']);
    }

    public function test_tenant_whatsapp_form_has_fixed_indonesia_prefix_and_numeric_limit(): void
    {
        $this->loginOperator();

        $this->get(route('operator.tenants.create'))
            ->assertOk()
            ->assertSeeText('+62')
            ->assertSee('data-indonesia-mobile-phone', false)
            ->assertSee('maxlength="12"', false);
    }

}
