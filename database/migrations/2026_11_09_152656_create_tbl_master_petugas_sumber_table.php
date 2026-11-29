<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_master_petugas_sumber', function (Blueprint $table) {
            $table->id('id_petugas_sumber');
            $table->string('fk_meter_induk')->unique();
            $table->integer('fk_n_engine')->nullable();
            $table->date('tgl_mulai_berlaku')->nullable();
            $table->date('tgl_selesai_berlaku')->nullable();
            $table->unsignedBigInteger('fk_status_petugas')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_master_petugas_sumber');
    }
};