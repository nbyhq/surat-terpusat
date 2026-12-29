<?php

namespace Database\Seeders;

use App\Models\OfficeBoy;
use Illuminate\Database\Seeder;

class OfficeBoySeeder extends Seeder
{
    public function run(): void
    {
        // [nama, nomor telepon, unit/lokasi tugas]
        $officeBoys = [
            ['Asep Sunandar', '080022003001', 'Gedung A'],
            ['Ujang Hermawan', '080022003002', 'Gedung A'],
            ['Dadan Ramdani', '080022003003', 'Gedung B'],
            ['Iwan Setiadi', '080022003004', 'Gedung B'],
            ['Cecep Mulyana', '080022003005', 'Gedung C'],
        ];

        foreach ($officeBoys as [$name, $phone, $unit]) {
            OfficeBoy::updateOrCreate(
                ['name' => $name],
                ['phone' => $phone, 'unit' => $unit, 'is_active' => true]
            );
        }

        $this->command?->info('Data Office Boy berhasil disiapkan.');
    }
}
