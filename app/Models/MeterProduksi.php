<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeterProduksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'periode',
        'nama_meteran',
        'angka_meter',
        'foto_meteran',
        'status_verifikasi',
        'petugas',
    ];
}