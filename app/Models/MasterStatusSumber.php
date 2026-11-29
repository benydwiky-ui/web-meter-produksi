<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterStatusSumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tbl_master_status_sumber';
    protected $primaryKey = 'id_status_sumber';

    protected $fillable = [
        'nm_status_sumber',
        'desc_status_sumber',
        'fk_status_gudang',
        'created_by',
        'updated_by',
        'deleted_by'
    ];
}