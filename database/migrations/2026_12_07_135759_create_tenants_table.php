<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();

            // ID dari database lama untuk kebutuhan migrasi
            $table->unsignedInteger('legacy_id')
                ->nullable()
                ->unique();

            // Informasi tenant
            $table->string('name', 150);
            $table->string('location', 150);

            // Informasi PIC
            $table->string('pic_name', 150);
            $table->string('pic_whatsapp', 20)->nullable();
            $table->string('pic_email', 255)->nullable();

            // Status tenant
            $table->boolean('is_active')->default(true);

            // Timestamp dan soft delete
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
