<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukm_programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ukm', 120);
            $table->string('kategori', 60);
            $table->string('jadwal_latihan', 120);
            $table->string('lokasi_latihan', 150);
            $table->string('program_unggulan', 180);
            $table->text('prestasi_terbaik')->nullable();
            $table->string('status_rekrutmen', 20)->default('Buka');
            $table->string('kontak_pic', 80)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukm_programs');
    }
};
