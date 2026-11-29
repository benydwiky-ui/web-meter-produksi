<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PencatatanMeterInduk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_pencatatan_meter_induk';

    protected $primaryKey = 'id_pencatatan_meter_induk';

    protected $fillable = [
        'fk_petugas_sumber',
        'fk_n_engine',
        'm3_awal',
        'm3_akhir',
        'm3_angkat',
        'foto_meteran',
        'm3_produksi',
        'total_biaya',
        'tgl_baca_meter',
        'fk_status_pembacaan',
        'fk_status_verifikasi',
        'created_by',
        'updated_by',
        'deleted_by',
        'verified_by',
        'verified_at'
    ];

    // Relasi ke User (Pembuat Pencatatan)
    public function pembuat()
    {
        return $this->belongsTo(
            User::class,
            'created_by',
            'id'
        );
    }

    // Relasi ke Master Meter Induk
        // Relasi ke tabel master meteran
    public function meterInduk()
    {
        // Asumsi: fk_n_engine di tabel pencatatan berelasi dengan kolom no_meteran di tabel master
        return $this->belongsTo(MasterMeterInduk::class, 'fk_n_engine', 'no_meteran');
    }
}