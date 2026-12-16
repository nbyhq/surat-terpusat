<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Pengguna yang melakukan aktivitas
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Jenis aktivitas
            $table->string('action', 100);

            // Data yang menjadi objek aktivitas
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            // Detail aktivitas dalam format JSON
            $table->json('details')->nullable();

            // Informasi IP pengguna
            $table->string('ip_address', 45)->nullable();

            // Waktu aktivitas
            $table->timestamp('created_at')->useCurrent();

            // Index pencarian objek aktivitas
            $table->index(
                ['subject_type', 'subject_id'],
                'activity_logs_subject_index'
            );

            // Index pencarian riwayat per pengguna
            $table->index(
                ['user_id', 'created_at'],
                'activity_logs_user_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
