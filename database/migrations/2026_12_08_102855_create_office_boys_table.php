<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_boys', function (Blueprint $table) {
            $table->id();

            // Nama Office Boy
            $table->string('name', 150);

            // Lantai atau unit kerja (opsional)
            $table->string('unit', 150)->nullable();

            // Status keaktifan Office Boy
            $table->boolean('is_active')->default(true)->index();

            // Timestamp dan soft delete
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_boys');
    }
};
