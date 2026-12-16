<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'name' => 'Tenant Demo A',
                'location' => 'Gedung A Lantai 2',
                'pic_name' => 'PIC Demo Satu',
                'pic_whatsapp' => '080000000001',
                'pic_email' => 'pic1@example.test',
                'is_active' => true,
            ],
            [
                'name' => 'Tenant Demo B',
                'location' => 'Gedung B Lantai 3',
                'pic_name' => 'PIC Demo Dua',
                'pic_whatsapp' => '080000000002',
                'pic_email' => 'pic2@example.test',
                'is_active' => true,
            ],
        ];

        foreach ($tenants as $tenant) {
            Tenant::updateOrCreate(
                ['name' => $tenant['name']],
                $tenant
            );
        }

        $this->command->info('Data tenant dummy berhasil disiapkan.');
    }
}
