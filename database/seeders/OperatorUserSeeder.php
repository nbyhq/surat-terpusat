<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class OperatorUserSeeder extends Seeder
{
    public function run(): void
    {
        $data = config('surat.seed.operator');

        $minimumPasswordLength = app()->environment(['local', 'testing'])
            ? 8
            : 12;

        if (
            empty($data['password'])
            || strlen($data['password']) < $minimumPasswordLength
        ) {
            throw new RuntimeException(
                'Password Operator belum dikonfigurasi dengan benar.'
            );
        }

        User::updateOrCreate(
            ['username' => $data['username']],
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => true,
            ]
        );

        $this->command?->info('Akun Operator berhasil disiapkan.');
    }
}
