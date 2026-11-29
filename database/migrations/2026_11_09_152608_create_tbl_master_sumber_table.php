<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_master_sumber', function (Blueprint $table) {
            $table->id('id_sumber');
            $table->string('kd_sumber')->unique();
            $table->string('nm_sumber', 50);
            $table->string('desc_sumber', 100)->nullable();
            $table->unsignedBigInteger('fk_status_gudang')->nullable(); // Akan dihubungkan nanti
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->softDeletes(); // otomatis membuat deleted_at
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_master_sumber');
    }
};