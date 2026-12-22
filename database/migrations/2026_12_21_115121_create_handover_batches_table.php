<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('office_boy_id')
                ->constrained('office_boys')
                ->restrictOnDelete();

            $table->foreignId('processed_by_user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Satu file foto untuk seluruh kiriman dalam batch.
            $table->string('photo_path', 255);

            $table->dateTime('picked_up_at')->index();
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        Schema::table('pickup_records', function (Blueprint $table) {
            $table->foreignId('handover_batch_id')
                ->nullable()
                ->after('incoming_item_id')
                ->constrained('handover_batches')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pickup_records', function (Blueprint $table) {
            $table->dropForeign(['handover_batch_id']);
            $table->dropColumn('handover_batch_id');
        });

        Schema::dropIfExists('handover_batches');
    }
};
