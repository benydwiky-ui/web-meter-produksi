<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_master_sumber', function (Blueprint $table) {
            // Menambahkan kolom alamat setelah desc_sumber
            $table->string('alamat')->nullable()->after('desc_sumber');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_master_sumber', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }
};