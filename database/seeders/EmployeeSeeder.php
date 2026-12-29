<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $firstNames = [
            'Adinda', 'Bagus', 'Citra', 'Danu', 'Elsa', 'Fikri', 'Galuh', 'Hendra', 'Intan', 'Jodi',
            'Kirana', 'Lutfi', 'Mira', 'Nanda', 'Oktavia', 'Prasetya', 'Qonita', 'Raka', 'Salsa', 'Teguh',
            'Utami', 'Vicky', 'Wening', 'Yudha', 'Zahra',
        ];
        $lastNames = [
            'Ardiansyah', 'Budiarti', 'Cahyadi', 'Damayanti', 'Erlangga', 'Febriyanti', 'Gunadi', 'Hapsari',
            'Irawan', 'Kusnadi', 'Laksmana', 'Maharani', 'Nugrahani', 'Permadi', 'Rahayuningsih', 'Saptono',
            'Triwibowo', 'Utomo', 'Wardhana', 'Yuliani',
        ];
        // [direktorat, divisi, bagian]
        $units = [
            ['Direktorat Teknologi', 'Divisi Teknologi Informasi', 'Pengembangan Aplikasi'],
            ['Direktorat Teknologi', 'Divisi Teknologi Informasi', 'Infrastruktur & Jaringan'],
            ['Direktorat Teknologi', 'Divisi Riset & Pengembangan', 'Inovasi Produk'],
            ['Direktorat Keuangan', 'Divisi Keuangan', 'Perbendaharaan'],
            ['Direktorat Keuangan', 'Divisi Manajemen Risiko', 'Audit Internal'],
            ['Direktorat Operasi', 'Divisi Produksi & Logistik', 'Pengadaan'],
            ['Direktorat Operasi', 'Divisi Manajemen Proyek', 'Implementasi Sistem'],
            ['Direktorat SDM & Umum', 'Divisi Sumber Daya Manusia', 'Rekrutmen & Talenta'],
            ['Direktorat SDM & Umum', 'Divisi Umum & Legal', 'Administrasi & Aset'],
            ['Direktorat Bisnis', 'Divisi Pemasaran & Penjualan', 'Penjualan Korporat'],
        ];
        $jobTitles = ['Staff', 'Staff', 'Staff', 'Senior Staff', 'Senior Staff', 'Supervisor', 'Asisten Manajer', 'Manajer'];

        for ($i = 0; $i < 100; $i++) {
            $first = $firstNames[$i % count($firstNames)];
            $last = $lastNames[($i * 7 + intdiv($i, count($firstNames))) % count($lastNames)];
            [$directorate, $division, $section] = $units[$i % count($units)];

            Employee::updateOrCreate(
                ['nipeg' => sprintf('2026%05d', $i + 1)],
                [
                    'name' => "{$first} {$last}",
                    'email' => strtolower("{$first}.{$last}").'@kantor.internal',
                    'directorate' => $directorate,
                    'division' => $division,
                    'section' => $section,
                    'job_title' => $jobTitles[$i % count($jobTitles)],
                ]
            );
        }

        $this->command?->info('Data pegawai berhasil disiapkan.');
    }
}
