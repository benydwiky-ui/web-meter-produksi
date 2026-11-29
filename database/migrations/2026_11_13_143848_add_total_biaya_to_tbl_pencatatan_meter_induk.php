<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_pencatatan_meter_induk', function (Blueprint $table) {
            // Menambahkan kolom total_biaya setelah m3_produksi
            $table->decimal('total_biaya', 15, 2)->nullable()->after('m3_produksi');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_pencatatan_meter_induk', function (Blueprint $table) {
            $table->dropColumn('total_biaya');
        });
    }
};