<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use LogicException;
use Tests\TestCase;

class EmployeeReadOnlyTest extends TestCase
{
    use RefreshDatabase;

    public function test_writes_are_allowed_in_writable_environments(): void
    {
        $employee = Employee::create(['nipeg' => 'A', 'name' => 'Pegawai A']);
        $employee->update(['name' => 'Pegawai A2']);

        $this->assertSame('Pegawai A2', Employee::find('A')->name);

        $employee->delete();

        $this->assertDatabaseCount('employees', 0);
    }

    public function test_every_kind_of_write_is_blocked_outside_writable_environments(): void
    {
        $employee = Employee::create(['nipeg' => 'A', 'name' => 'Pegawai A']);

        // Simulasi environment produksi.
        config(['erp.employee_writable_environments' => []]);

        $attempts = [
            'create' => fn () => Employee::create(['nipeg' => 'B', 'name' => 'B']),
            'updateOrCreate' => fn () => Employee::updateOrCreate(['nipeg' => 'A'], ['name' => 'X']),
            'model update' => fn () => $employee->update(['name' => 'X']),
            'model save' => function () use ($employee) {
                $employee->name = 'X';
                $employee->save();
            },
            'model delete' => fn () => $employee->delete(),
            'query update' => fn () => Employee::where('nipeg', 'A')->update(['name' => 'X']),
            'query delete' => fn () => Employee::query()->delete(),
            'upsert' => fn () => Employee::upsert([['nipeg' => 'A', 'name' => 'X']], ['nipeg'], ['name']),
            'insert' => fn () => Employee::query()->insert(['nipeg' => 'B', 'name' => 'B']),
            'increment' => fn () => Employee::query()->increment('id_tidak_ada'),
            'truncate' => fn () => Employee::query()->truncate(),
        ];

        foreach ($attempts as $label => $attempt) {
            $this->assertThrows($attempt, LogicException::class, null, "Penulisan '{$label}' seharusnya diblokir.");
        }

        // Data tidak berubah sama sekali.
        $this->assertSame(1, DB::table('employees')->count());
        $this->assertSame('Pegawai A', DB::table('employees')->where('nipeg', 'A')->value('name'));
    }

    public function test_reading_still_works_when_writes_are_blocked(): void
    {
        Employee::create(['nipeg' => 'A', 'name' => 'Pegawai A']);

        config(['erp.employee_writable_environments' => []]);

        $this->assertSame(1, Employee::active()->count());
        $this->assertSame('Pegawai A', Employee::find('A')->name);
    }

    public function test_no_write_routes_exist_for_employees(): void
    {
        $offenders = [];

        foreach (Route::getRoutes() as $route) {
            if (! str_contains(strtolower($route->uri()), 'employee')) {
                continue;
            }

            $writeMethods = array_diff($route->methods(), ['GET', 'HEAD']);

            if ($writeMethods !== []) {
                $offenders[] = implode('|', $writeMethods).' '.$route->uri();
            }
        }

        $this->assertSame([], $offenders, 'Data pegawai read-only, tidak boleh ada route tulis untuk employees.');
    }
}
