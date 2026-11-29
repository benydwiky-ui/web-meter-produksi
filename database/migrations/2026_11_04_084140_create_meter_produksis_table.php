<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meter_produksis', function (Blueprint $table) {
            $table->id();
            $table->string('periode'); // Contoh: 2026-11
            $table->string('nama_meteran'); // Contoh: Meteran 1, Meteran 2
            $table->integer('angka_meter');
            $table->string('foto_meteran')->nullable(); // Untuk simpan nama file gambar
            $table->string('status_verifikasi')->default('MENUNGGU'); // MENUNGGU, TERVERIFIKASI, BACA ULANG
            $table->string('petugas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meter_produksis');
    }
};