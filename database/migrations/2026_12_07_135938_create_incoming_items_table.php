<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_items', function (Blueprint $table) {
            $table->id();

            // Referensi transaksi database lama
            $table->unsignedInteger('legacy_id')
                ->nullable()
                ->unique();

            // Nomor referensi internal
            $table->string('reference_no', 50)
                ->nullable()
                ->unique();

            // Informasi kedatangan dan pengirim
            $table->dateTime('arrived_at');
            $table->string('sender_name', 255);

            // Jenis penerima
            $table->enum('recipient_type', [
                'employee',
                'tenant',
                'legacy_unresolved'
            ]);

            // Relasi penerima pegawai atau tenant
            $table->string('employee_nipeg', 20)->nullable();
            $table->foreign('employee_nipeg')
                ->references('nipeg')
                ->on('employees')
                ->restrictOnDelete();

            $table->foreignId('tenant_id')
                ->nullable()
                ->constrained('tenants')
                ->restrictOnDelete();

            // Snapshot informasi penerima
            $table->string('recipient_name_snapshot', 150)
                ->nullable();

            $table->string('recipient_email_snapshot', 255)
                ->nullable();

            $table->string('unit_name', 255)->nullable();

            // Jenis surat/paket dan kategori
            $table->enum('item_type', [
                'letter',
                'package'
            ]);

            $table->enum('category', [
                'official',
                'non_official'
            ]);

            $table->string('title', 255);

            // Nomor resi boleh kosong
            $table->string('tracking_number', 100)
                ->nullable()
                ->index();

            // Status transaksi
            $table->enum('status', [
                'pending',
                'picked_up'
            ])->default('pending');

            // Pengguna yang mencatat transaksi
            $table->foreignId('created_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informasi petugas pada transaksi lama
            $table->string('legacy_created_by_name', 100)
                ->nullable();

            $table->dateTime('recorded_at')->nullable();

            // Index untuk monitoring berdasarkan status dan tanggal
            $table->index(
                ['status', 'arrived_at'],
                'incoming_items_status_arrived_index'
            );

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_items');
    }
};
