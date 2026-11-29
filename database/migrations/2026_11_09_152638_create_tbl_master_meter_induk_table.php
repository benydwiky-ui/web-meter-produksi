<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_master_meter_induk', function (Blueprint $table) {
            $table->id('id_master_meter_induk');
            $table->string('nm_master_meter_induk')->unique();
            $table->string('no_meteran')->nullable();
            $table->integer('kapasitas_id')->nullable();
            $table->unsignedBigInteger('fk_master_sumber')->nullable();
            $table->unsignedBigInteger('fk_status_meter_induk')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_master_meter_induk');
    }
};