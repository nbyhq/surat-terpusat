<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\User;
use App\Services\ErpEmployeeReader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class EmployeeSyncTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ganti pembaca ERP dengan data palsu agar tes tidak butuh database ERP.
     */
    private function fakeErp(array $rows): void
    {
        $this->app->instance(
            ErpEmployeeReader::class,
            new class($rows) extends ErpEmployeeReader
            {
                public function __construct(private array $rows)
                {
                }

                public function fetch(): Collection
                {
                    return collect($this->rows);
                }
            }
        );
    }

    private function erpRow(string $nipeg, array $override = []): array
    {
        return array_merge([
            'nipeg' => $nipeg,
            'name' => "Pegawai {$nipeg}",
            'email' => "{$nipeg}@example.test",
            'directorate' => 'Direktorat Demo',
            'division' => 'Divisi Demo',
            'section' => 'Bagian Demo',
            'job_title' => 'Staf',
        ], $override);
    }

    public function test_sync_creates_updates_reactivates_and_deactivates(): void
    {
        Employee::create(['nipeg' => 'A', 'name' => 'Nama Lama']);
        Employee::create(['nipeg' => 'B', 'name' => 'Pegawai B']);
        Employee::create(['nipeg' => 'C', 'name' => 'Pegawai C', 'is_active' => false]);

        $this->fakeErp([
            $this->erpRow('A', ['name' => 'Nama Baru', 'email' => '  A@Example.TEST ']),
            $this->erpRow('C'),
            $this->erpRow('D'),
        ]);

        $this->artisan('employees:sync')->assertSuccessful();

        $a = Employee::find('A');
        $this->assertSame('Nama Baru', $a->name);
        $this->assertSame('a@example.test', $a->email);
        $this->assertTrue($a->is_active);
        $this->assertNotNull($a->synced_at);

        $this->assertFalse(Employee::find('B')->is_active);
        $this->assertTrue(Employee::find('C')->is_active);
        $this->assertTrue(Employee::find('D')->is_active);

        $log = ActivityLog::where('action', 'employee.synced')->firstOrFail();
        $this->assertNull($log->user_id);
        $this->assertSame(1, $log->details['created']);
        $this->assertSame(1, $log->details['reactivated']);
        $this->assertSame(1, $log->details['deactivated']);
    }

    public function test_sync_is_aborted_when_erp_returns_nothing(): void
    {
        Employee::create(['nipeg' => 'A', 'name' => 'Pegawai A']);

        $this->fakeErp([]);

        $this->artisan('employees:sync')->assertFailed();

        $this->assertTrue(Employee::find('A')->is_active);
        $this->assertDatabaseHas('activity_logs', ['action' => 'employee.sync_failed']);
        $this->assertDatabaseMissing('activity_logs', ['action' => 'employee.synced']);
    }

    public function test_mass_deactivation_is_blocked_unless_forced(): void
    {
        foreach (range(1, 10) as $i) {
            Employee::create(['nipeg' => "E{$i}", 'name' => "Pegawai {$i}"]);
        }

        $this->fakeErp([$this->erpRow('E1')]);

        $this->artisan('employees:sync')->assertFailed();
        $this->assertSame(10, Employee::active()->count());

        $this->artisan('employees:sync', ['--force' => true])->assertSuccessful();
        $this->assertSame(1, Employee::active()->count());
    }

    public function test_invalid_nipeg_is_skipped_and_numeric_nipeg_stays_string(): void
    {
        $this->fakeErp([
            $this->erpRow('198501012010'),
            $this->erpRow(str_repeat('9', 25)),
            $this->erpRow('   '),
            $this->erpRow('DUP', ['name' => 'Pertama']),
            $this->erpRow('DUP', ['name' => 'Kedua']),
        ]);

        $this->artisan('employees:sync')->assertSuccessful();

        $this->assertSame(2, Employee::count());
        $this->assertSame('198501012010', Employee::find('198501012010')->nipeg);
        $this->assertSame('Kedua', Employee::find('DUP')->name);

        $log = ActivityLog::where('action', 'employee.synced')->firstOrFail();
        $this->assertSame(5, $log->details['erp_rows']);
        $this->assertSame(3, $log->details['skipped']);
    }

    public function test_inactive_employee_cannot_receive_new_items(): void
    {
        $operator = User::create([
            'name' => 'Operator',
            'username' => 'operator',
            'email' => 'operator@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);

        Employee::create(['nipeg' => 'X1', 'name' => 'Sudah Resign', 'is_active' => false]);

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d H:i:s'),
                'sender_name' => 'Pengirim',
                'recipient_type' => 'employee',
                'employee_nipeg' => 'X1',
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat Uji',
            ])
            ->assertSessionHasErrors('employee_nipeg');

        $this->assertDatabaseCount('incoming_items', 0);
    }

    public function test_sync_still_works_when_writes_are_blocked(): void
    {
        // Simulasi environment produksi: hanya employees:sync yang boleh menulis.
        config(['erp.employee_writable_environments' => []]);

        $this->fakeErp([$this->erpRow('A'), $this->erpRow('B')]);

        $this->artisan('employees:sync')->assertSuccessful();

        $this->assertSame(2, Employee::active()->count());

        // Dan penulisan di luar sync tetap diblokir setelahnya.
        $this->assertThrows(
            fn () => Employee::where('nipeg', 'A')->update(['name' => 'X']),
            \LogicException::class
        );
    }
}
