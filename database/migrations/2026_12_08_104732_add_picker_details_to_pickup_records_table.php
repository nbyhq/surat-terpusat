<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_records', function (Blueprint $table) {
            // Jenis orang yang melakukan pengambilan.
            // recipient, office_boy, atau other.
            $table->string('actual_picker_type', 20)->nullable();

            // Relasi ke master OB jika pengambilan dilakukan oleh OB.
            $table->foreignId('office_boy_id')
                ->nullable()
                ->constrained('office_boys')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pickup_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('office_boy_id');
            $table->dropColumn('actual_picker_type');
        });
    }
};
