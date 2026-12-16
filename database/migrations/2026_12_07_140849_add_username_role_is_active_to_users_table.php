<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Username untuk login
            $table->string('username', 50)
                ->unique()
                ->after('name');

            // Role pengguna
            $table->enum('role', [
                'admin',
                'operator'
            ])->default('operator')->after('password');

            // Status aktif akun
            $table->boolean('is_active')
                ->default(true)
                ->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_username_unique');

            $table->dropColumn([
                'username',
                'role',
                'is_active',
            ]);
        });
    }
};
