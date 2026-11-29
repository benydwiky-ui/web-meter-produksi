<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterPetugasSumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_master_petugas_sumber';
    protected $primaryKey = 'id_petugas_sumber';

    protected $fillable = [
        'fk_meter_induk',
        'fk_n_engine',
        'tgl_mulai_berlaku',
        'tgl_selesai_berlaku',
        'fk_status_petugas',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}