<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\OfficeBoy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeBoyTest extends TestCase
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

    private function officeBoyData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'OB Pengujian',
            'phone' => '81234567890',
            'unit' => 'Gedung A Lantai 2',
            'is_active' => '1',
        ], $overrides);
    }

    private function createOfficeBoy(array $overrides = []): OfficeBoy
    {
        return OfficeBoy::create(
            $this->officeBoyData($overrides)
        );
    }

    public function test_guest_cannot_access_office_boy_pages(): void
    {
        $this->get(route('operator.office-boys.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.office-boys.create'))
            ->assertRedirect(route('login'));
    }

    public function test_operator_can_view_office_boy_list(): void
    {
        $this->loginOperator();

        $this->createOfficeBoy();

        $this->get(route('operator.office-boys.index'))
            ->assertOk()
            ->assertSeeText('OB Pengujian');
    }

    public function test_operator_can_create_office_boy(): void
    {
        $this->loginOperator();

        $response = $this->post(
            route('operator.office-boys.store'),
            $this->officeBoyData()
        );

        $officeBoy = OfficeBoy::where(
            'name',
            'OB Pengujian'
        )->firstOrFail();

        $response->assertRedirect(
            route('operator.office-boys.show', $officeBoy)
        );

        $this->assertDatabaseHas('office_boys', [
            'name' => 'OB Pengujian',
            'phone' => '+6281234567890',
            'unit' => 'Gedung A Lantai 2',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'office_boy.created',
            'subject_type' => OfficeBoy::class,
            'subject_id' => $officeBoy->id,
        ]);
    }

    public function test_office_boy_requires_name(): void
    {
        $this->loginOperator();

        $this->from(route('operator.office-boys.create'))
            ->post(route('operator.office-boys.store'), [
                'name' => '',
                'unit' => 'Gedung A',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors(['name']);
    }

    public function test_office_boy_phone_is_optional_and_must_be_a_valid_phone_format(): void
    {
        $this->loginOperator();

        // Legacy and new records may omit the phone number.
        $this->post(
            route('operator.office-boys.store'),
            $this->officeBoyData(['phone' => ''])
        )->assertRedirect();

        $this->from(route('operator.office-boys.create'))
            ->post(route('operator.office-boys.store'),
                $this->officeBoyData(['phone' => 'nomor-telepon-tidak-valid'])
            )
            ->assertSessionHasErrors(['phone']);

        // 12 national digits + country code 62 = 14 digits total: accepted.
        $this->post(
            route('operator.office-boys.store'),
            $this->officeBoyData(['phone' => '812345678901'])
        )->assertRedirect();

        // 13 national digits + country code 62 = 15 digits total: rejected.
        $this->from(route('operator.office-boys.create'))
            ->post(
                route('operator.office-boys.store'),
                $this->officeBoyData(['phone' => '8123456789012'])
            )
            ->assertSessionHasErrors(['phone']);
    }

    public function test_operator_can_view_office_boy_detail_and_edit_form(): void
    {
        $this->loginOperator();

        $officeBoy = $this->createOfficeBoy();

        $this->get(route('operator.office-boys.show', $officeBoy))
            ->assertOk()
            ->assertSeeText('OB Pengujian')
            ->assertSeeText('+6281234567890');

        $this->get(route('operator.office-boys.edit', $officeBoy))
            ->assertOk()
            ->assertSeeText('Edit Data OB')
            ->assertSee('name="phone"', false);
    }

    public function test_operator_can_update_office_boy(): void
    {
        $this->loginOperator();

        $officeBoy = $this->createOfficeBoy();

        $response = $this->put(
            route('operator.office-boys.update', $officeBoy),
            $this->officeBoyData([
                'name' => 'OB Diperbarui',
                'phone' => '81234567890',
                'unit' => 'Gedung B Lantai 3',
                'is_active' => '0',
            ])
        );

        $response->assertRedirect(
            route('operator.office-boys.show', $officeBoy)
        );

        $this->assertDatabaseHas('office_boys', [
            'id' => $officeBoy->id,
            'name' => 'OB Diperbarui',
            'phone' => '+6281234567890',
            'unit' => 'Gedung B Lantai 3',
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'office_boy.updated',
            'subject_type' => OfficeBoy::class,
            'subject_id' => $officeBoy->id,
        ]);
    }

    public function test_operator_can_search_and_filter_office_boys(): void
    {
        $this->loginOperator();

        $this->createOfficeBoy([
            'name' => 'OB Uji Aurora',
            'is_active' => true,
        ]);

        $this->createOfficeBoy([
            'name' => 'OB Uji Cendana',
            'phone' => '089876543210',
            'is_active' => false,
        ]);

        $this->get(route('operator.office-boys.index', [
            'search' => 'OB Uji Aurora',
        ]))
            ->assertOk()
            ->assertSeeText('OB Uji Aurora')
            ->assertDontSeeText('OB Uji Cendana');

        $this->get(route('operator.office-boys.index', [
            'search' => '081234567890',
        ]))
            ->assertOk()
            ->assertSeeText('OB Uji Aurora')
            ->assertDontSeeText('OB Uji Cendana');

        $this->get(route('operator.office-boys.index', [
            'status' => 'inactive',
        ]))
            ->assertOk()
            ->assertSeeText('OB Uji Cendana')
            ->assertDontSeeText('OB Uji Aurora');
    }

    public function test_operator_can_soft_delete_office_boy(): void
    {
        $this->loginOperator();

        $officeBoy = $this->createOfficeBoy();

        $this->delete(
            route('operator.office-boys.destroy', $officeBoy)
        )->assertRedirect(route('operator.office-boys.index'));

        $this->assertSoftDeleted('office_boys', [
            'id' => $officeBoy->id,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'office_boy.deleted',
            'subject_type' => OfficeBoy::class,
            'subject_id' => $officeBoy->id,
        ]);
    }
}
