<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_master_status_sumber', function (Blueprint $table) {
            $table->id('id_status_sumber');
            $table->string('nm_status_sumber', 50);
            $table->string('desc_status_sumber', 100)->nullable();
            $table->unsignedBigInteger('fk_status_gudang')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_master_status_sumber');
    }
};