<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException(
                'DatabaseSeeder ini hanya boleh dijalankan di local/testing.'
            );
        }

        $this->call([
            AdminUserSeeder::class,
            OperatorUserSeeder::class,
            EmployeeSeeder::class,
            TenantSeeder::class,
        ]);
    }
}
