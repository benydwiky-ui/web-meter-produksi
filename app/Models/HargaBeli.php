<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HargaBeli extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_harga_beli';
    protected $primaryKey = 'id_harga_beli';

    protected $fillable = [
        'fk_master_sumber',
        'harga_beli_per_m3',
        'tgl_mulai_berlaku',
        'tgl_akhir_berlaku',
        'fk_status_harga_beli',
        'created_by',
        'updated_by',
        'deleted_by',
        'verified_by',
        'verified_at'
    ];

    // Relasi ke tabel Master Sumber
    public function masterSumber()
    {
        return $this->belongsTo(MasterSumber::class, 'fk_master_sumber', 'kd_sumber');
    }
}