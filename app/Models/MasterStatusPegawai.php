<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterStatusPegawai extends Model
{
    protected $table = 'tbl_master_status_pegawai';
    protected $primaryKey = 'id_status_pegawai';
    public $timestamps = false;

    public function pegawai()
    {
        return $this->hasMany(MasterPegawai::class, 'status', 'id_status_pegawai');
    }
}