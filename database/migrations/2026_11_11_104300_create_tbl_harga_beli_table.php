<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_harga_beli', function (Blueprint $table) {
            $table->id('id_harga_beli');
            $table->string('fk_master_sumber')->unique(); // Sesuai gambar bertipe varchar dan unique
            $table->integer('harga_beli_per_m3');
            $table->date('tgl_mulai_berlaku')->nullable();
            $table->date('tgl_akhir_berlaku')->nullable();
            $table->integer('fk_status_harga_beli')->nullable();
            
            $table->integer('created_by')->nullable();
            $table->dateTime('created_at')->nullable();
            $table->integer('updated_by')->nullable();
            $table->dateTime('updated_at')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->integer('verified_by')->nullable();
            $table->dateTime('verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_harga_beli');
    }
};