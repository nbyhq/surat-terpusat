<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $data = config('surat.seed.admin');

        $minimumPasswordLength = app()->environment(['local', 'testing']) ? 8 : 12;

        if (! is_string($data['password'] ?? null) || strlen($data['password']) < $minimumPasswordLength) {
            throw new RuntimeException(
                'Password Admin belum dikonfigurasi dengan benar.'
            );
        }

        User::updateOrCreate(
            ['username' => $data['username']],
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->command->info('Akun Admin berhasil disiapkan.');
    }
}
