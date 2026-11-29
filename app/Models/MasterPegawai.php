<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPegawai extends Model
{
    protected $table = 'tbl_master_pegawai';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function jabatan()
    {
        return $this->belongsTo(MasterJabatan::class, 'fk_jabatan', 'id_jabatan');
    }

    public function statusPegawai()
    {
        return $this->belongsTo(MasterStatusPegawai::class, 'status', 'id_status_pegawai');
    }
}