<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Pegawai yang tidak lagi muncul di ERP ditandai nonaktif, bukan dihapus,
            // karena incoming_items.employee_nipeg memakai restrictOnDelete.
            $table->boolean('is_active')
                ->default(true)
                ->index()
                ->after('job_title');

            // Terakhir kali pegawai ini terlihat di ERP.
            $table->timestamp('synced_at')
                ->nullable()
                ->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropColumn(['is_active', 'synced_at']);
        });
    }
};
