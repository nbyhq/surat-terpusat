<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        $adminIds = DB::table('users')
            ->where('role', 'admin')
            ->pluck('id');

        if ($adminIds->isNotEmpty()) {
            // Pertahankan catatan aktivitas, tetapi lepaskan relasi ke akun Admin yang dihapus.
            if (Schema::hasTable('activity_logs')) {
                DB::table('activity_logs')
                    ->whereIn('user_id', $adminIds)
                    ->update(['user_id' => null]);
            }

            if (Schema::hasTable('pickup_records')) {
                DB::table('pickup_records')
                    ->whereIn('processed_by_user_id', $adminIds)
                    ->update(['processed_by_user_id' => null]);
            }

            if (Schema::hasTable('incoming_items')) {
                DB::table('incoming_items')
                    ->whereIn('created_by_user_id', $adminIds)
                    ->update(['created_by_user_id' => null]);
            }

            DB::table('users')
                ->whereIn('id', $adminIds)
                ->delete();
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'operator'])
                ->default('operator')
                ->after('password');
        });
    }
};
