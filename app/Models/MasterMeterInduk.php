<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterMeterInduk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_master_meter_induk';

    protected $primaryKey = 'id_master_meter_induk';

    protected $fillable = [
        'nm_master_meter_induk',
        'no_meteran',
        'kapasitas_id',
        'fk_master_sumber',
        'fk_status_meter_induk',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // Relasi ke tabel Master Sumber
    public function sumberAir()
    {
        return $this->belongsTo(
            MasterSumber::class,
            'fk_master_sumber',
            'id_sumber'
        );
    }
}