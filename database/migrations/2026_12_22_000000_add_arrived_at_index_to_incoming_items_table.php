<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incoming_items', function (Blueprint $table) {
            // Dipakai filter periode laporan; index (status, arrived_at) tidak bisa melayani filter tanggal saja.
            $table->index('arrived_at', 'incoming_items_arrived_at_index');
        });
    }

    public function down(): void
    {
        Schema::table('incoming_items', function (Blueprint $table) {
            $table->dropIndex('incoming_items_arrived_at_index');
        });
    }
};
