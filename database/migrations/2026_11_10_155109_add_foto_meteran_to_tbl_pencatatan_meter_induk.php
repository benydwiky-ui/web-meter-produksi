<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_pencatatan_meter_induk', function (Blueprint $table) {
            // Menambahkan kolom foto_meteran setelah m3_angkut
            $table->string('foto_meteran')->nullable()->after('m3_angkut');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_pencatatan_meter_induk', function (Blueprint $table) {
            $table->dropColumn('foto_meteran');
        });
    }
};