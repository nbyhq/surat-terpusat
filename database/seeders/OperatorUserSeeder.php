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

        $user = User::firstOrNew(['username' => $data['username']]);

        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => true,
        ]);

        // Password hanya diisi saat akun dibuat, agar password yang sudah diganti tidak tertimpa.
        if (! $user->exists) {
            $user->password = $data['password'];
        }

        $user->save();

        $this->command?->info('Akun Operator berhasil disiapkan.');
    }
}
