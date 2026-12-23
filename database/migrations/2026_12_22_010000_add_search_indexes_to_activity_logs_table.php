<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // Halaman Activity Log selalu diurutkan dari yang terbaru.
            $table->index('created_at', 'activity_logs_created_at_index');
            // Untuk daftar jenis aktivitas (SELECT DISTINCT action) dan filter per aksi.
            $table->index('action', 'activity_logs_action_index');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_logs_created_at_index');
            $table->dropIndex('activity_logs_action_index');
        });
    }
};
