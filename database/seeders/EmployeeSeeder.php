<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'nipeg' => 'DEV000001',
                'name' => 'Pegawai Demo Satu',
                'email' => 'pegawai1@example.test',
                'directorate' => 'Direktorat Teknologi',
                'division' => 'Divisi Teknologi Informasi',
                'section' => 'Pengembangan Aplikasi',
                'job_title' => 'Staff',
            ],
            [
                'nipeg' => 'DEV000002',
                'name' => 'Pegawai Demo Dua',
                'email' => 'pegawai2@example.test',
                'directorate' => 'Direktorat Keuangan',
                'division' => 'Divisi Keuangan',
                'section' => 'Administrasi',
                'job_title' => 'Staff',
            ],
        ];

        foreach ($employees as $employee) {
            if ($employee['email'] !== null) {
                $employee['email'] = strtolower($employee['nipeg']).'@example.test';
            }

            Employee::updateOrCreate(
                ['nipeg' => $employee['nipeg']],
                $employee
            );
        }

        $this->command->info('Data pegawai dummy berhasil disiapkan.');
    }
}
