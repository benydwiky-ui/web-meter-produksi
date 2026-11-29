<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterSumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_master_sumber';

    protected $primaryKey = 'id_sumber';

    protected $fillable = [
        'kd_sumber',
        'nm_sumber',
        'alamat',
        'desc_sumber',
        'fk_status_gudang',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // Relasi ke Status Sumber
    public function statusSumber()
    {
        return $this->belongsTo(
            MasterStatusSumber::class,
            'fk_status_gudang',
            'id_status_sumber'
        );
    }

    // Relasi Many-to-Many ke User (Petugas)
    public function petugas()
    {
        return $this->belongsToMany(
            User::class,
            'tbl_petugas_sumber_akses',
            'kd_sumber',
            'user_id'
        );
    }
}