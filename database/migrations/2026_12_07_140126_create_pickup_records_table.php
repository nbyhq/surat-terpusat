<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_records', function (Blueprint $table) {
            $table->id();

            // Satu transaksi hanya memiliki satu record pengambilan
            $table->foreignId('incoming_item_id')
                ->unique()
                ->constrained('incoming_items')
                ->restrictOnDelete();

            // Identitas orang yang mengambil paket
            $table->string('actual_picker_name', 150)->nullable();

            // Operator yang memproses pengambilan
            $table->foreignId('processed_by_user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Lokasi foto bukti serah terima
            $table->string('photo_path', 255)->nullable();

            // Waktu pengambilan
            $table->dateTime('picked_up_at')
                ->nullable()
                ->index();

            // Keterangan tambahan
            $table->text('notes')->nullable();

            // Penanda data hasil migrasi database lama
            $table->boolean('is_legacy_record')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_records');
    }
};
