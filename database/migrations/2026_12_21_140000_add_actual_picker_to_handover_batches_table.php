<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handover_batches', function (Blueprint $table) {
            // Batch dapat dilakukan oleh penerima atau perwakilan,
            // sehingga Office Boy tidak selalu wajib.
            $table->foreignId('office_boy_id')
                ->nullable()
                ->change();

            $table->string('actual_picker_type', 30)
                ->default('office_boy')
                ->after('office_boy_id');

            $table->string('actual_picker_name', 150)
                ->nullable()
                ->after('actual_picker_type');
        });
    }

    public function down(): void
    {
        Schema::table('handover_batches', function (Blueprint $table) {
            $table->dropColumn([
                'actual_picker_type',
                'actual_picker_name',
            ]);

            $table->foreignId('office_boy_id')
                ->nullable(false)
                ->change();
        });
    }
};
