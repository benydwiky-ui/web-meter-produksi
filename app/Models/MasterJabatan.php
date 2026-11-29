<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterJabatan extends Model
{
    protected $table = 'tbl_master_jabatan';
    protected $primaryKey = 'id_jabatan';
    public $timestamps = false;

    public function pegawai()
    {
        return $this->hasMany(MasterPegawai::class, 'fk_jabatan', 'id_jabatan');
    }
}