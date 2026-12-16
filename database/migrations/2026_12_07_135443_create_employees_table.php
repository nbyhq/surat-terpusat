
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            // Primary Key: Nomor Induk Pegawai
            $table->string('nipeg', 20)->primary();

            // Identitas pegawai
            $table->string('name', 150)->nullable();
            $table->string('email', 255)->nullable();

            // Informasi organisasi
            $table->string('directorate', 150)->nullable();
            $table->string('division', 150)->nullable()->index();
            $table->string('section', 150)->nullable();
            $table->string('job_title', 150)->nullable();

            // Waktu pencatatan dan pembaruan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
