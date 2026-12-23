<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonitoringTest extends TestCase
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

    private function createEmployee(): Employee
    {
        return Employee::create([
            'nipeg' => 'MON000001',
            'name' => 'Pegawai Monitoring',
            'email' => 'monitoring@example.test',
            'directorate' => 'Direktorat Demo',
            'division' => 'Divisi Demo',
            'section' => 'Bagian Demo',
            'job_title' => 'Staf Demo',
        ]);
    }

    private function createItem(
        User $user,
        Employee $employee,
        string $reference,
        string $tracking,
        string $type,
        string $status
    ): IncomingItem {
        return IncomingItem::create([
            'reference_no' => $reference,
            'arrived_at' => now(),
            'sender_name' => 'Pengirim Monitoring',
            'recipient_type' => 'employee',
            'employee_nipeg' => $employee->nipeg,
            'recipient_name_snapshot' => $employee->name,
            'recipient_email_snapshot' => $employee->email,
            'unit_name' => $employee->division,
            'item_type' => $type,
            'category' => 'official',
            'title' => 'Kiriman Pengujian',
            'tracking_number' => $tracking,
            'status' => $status,
            'created_by_user_id' => $user->id,
            'recorded_at' => now(),
        ]);
    }

    public function test_guest_cannot_open_monitoring_page(): void
    {
        $this->get(route('operator.incoming-items.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_operator_can_open_monitoring_page(): void
    {
        $operator = $this->createUser();

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index'))
            ->assertOk()
            ->assertSee('Surat & Paket');
    }

    public function test_operator_can_search_by_tracking_number(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->createItem($operator, $employee, 'MON-REF-001', 'MON-RESI-001', 'letter', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-002', 'MON-RESI-002', 'package', 'pending');

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index', [
                'search' => 'MON-RESI-001',
            ]))
            ->assertOk()
            ->assertSee('MON-RESI-001')
            ->assertDontSee('MON-RESI-002');
    }

    public function test_operator_can_filter_by_status_and_item_type(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->createItem($operator, $employee, 'MON-REF-003', 'MON-RESI-003', 'letter', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-004', 'MON-RESI-004', 'package', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-005', 'MON-RESI-005', 'package', 'picked_up');

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index', [
                'status' => 'pending',
                'item_type' => 'package',
            ]))
            ->assertOk()
            ->assertSee('MON-RESI-004')
            ->assertDontSee('MON-RESI-003')
            ->assertDontSee('MON-RESI-005');
    }

    public function test_operator_can_filter_by_category(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->createItem(
            $operator, $employee,
            'MON-CAT-001', 'MON-RESI-CAT-001', 'letter', 'pending'
        );

        $nonOfficialItem = $this->createItem(
            $operator, $employee,
            'MON-CAT-002', 'MON-RESI-CAT-002', 'package', 'pending'
        );

        $nonOfficialItem->update(['category' => 'non_official']);

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index', [
                'category' => 'non_official',
            ]))
            ->assertOk()
            ->assertSee('MON-RESI-CAT-002')
            ->assertDontSee('MON-RESI-CAT-001');
    }

    public function test_search_treats_percent_and_underscore_literally(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->createItem($operator, $employee, 'MON-REF-020', 'PROMO%50', 'letter', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-021', 'MON-RESI-021', 'letter', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-022', 'RESI_UJI_A', 'letter', 'pending');
        $this->createItem($operator, $employee, 'MON-REF-023', 'RESIXUJIXB', 'letter', 'pending');

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index', ['search' => '%']))
            ->assertOk()
            ->assertSee('PROMO%50')
            ->assertDontSee('MON-RESI-021');

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.index', ['search' => 'RESI_UJI']))
            ->assertOk()
            ->assertSee('RESI_UJI_A')
            ->assertDontSee('RESIXUJIXB');
    }
}
