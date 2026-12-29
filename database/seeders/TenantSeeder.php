<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, lokasi, PIC, WhatsApp, email]
        $tenants = [
            ['PT Arunika Solusi Digital', 'Gedung A Lantai 2', 'Ratih Kumaladewi', '080011002001', 'ratih@arunikasolusi.internal'],
            ['CV Bumi Lestari Grafika', 'Gedung A Lantai 3', 'Arman Sudrajat', '080011002002', 'arman@bumilestari.internal'],
            ['Koperasi Karya Sejahtera', 'Gedung B Lantai 1', 'Nining Suryani', '080011002003', 'nining@karyasejahtera.internal'],
            ['PT Cakrawala Medika Prima', 'Gedung B Lantai 3', 'Dimas Haryanto', '080011002004', 'dimas@cakrawalamedika.internal'],
            ['PT Samudra Niaga Utama', 'Gedung C Lantai 2', 'Lestari Widyawati', '080011002005', 'lestari@samudraniaga.internal'],
        ];

        foreach ($tenants as [$name, $location, $pic, $whatsapp, $email]) {
            Tenant::updateOrCreate(
                ['name' => $name],
                [
                    'location' => $location,
                    'pic_name' => $pic,
                    'pic_whatsapp' => $whatsapp,
                    'pic_email' => $email,
                    'is_active' => true,
                ]
            );
        }

        $this->command?->info('Data tenant berhasil disiapkan.');
    }
}
