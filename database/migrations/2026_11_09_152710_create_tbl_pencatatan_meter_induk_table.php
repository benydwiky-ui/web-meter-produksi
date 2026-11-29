<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_pencatatan_meter_induk', function (Blueprint $table) {
            $table->id('id_pencatatan_meter_induk');
            $table->string('fk_petugas_sumber')->nullable();
            $table->integer('fk_n_engine')->nullable();
            $table->integer('m3_awal')->nullable();
            $table->integer('m3_akhir')->nullable();
            $table->integer('m3_angkut')->nullable();
            $table->integer('m3_produksi')->nullable(); // Diisi setelah verifikasi
            $table->dateTime('tgl_baca_meter')->nullable();
            $table->unsignedBigInteger('fk_status_pembacaan')->nullable();
            $table->unsignedBigInteger('fk_status_verifikasi')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->dateTime('verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_pencatatan_meter_induk');
    }
};