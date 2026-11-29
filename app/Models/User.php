<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens; 

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp', 
        'fk_n_engine', // Tambahan agar bisa menyimpan NIP Pegawai
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi Many-to-Many ke tabel Master Sumber Air.
     */
    public function aksesSumber()
    {
        return $this->belongsToMany(
            MasterSumber::class,          
            'tbl_petugas_sumber_akses',   
            'user_id',                    
            'kd_sumber',                  
            'id',                         
            'kd_sumber'                   
        );
    }

    /**
     * Relasi ke tabel Master Pegawai berdasarkan NIP (n_engine)
     */
    public function pegawai()
    {
        return $this->belongsTo(MasterPegawai::class, 'fk_n_engine', 'n_engine');
    }
}