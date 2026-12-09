<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPenyedia extends Model
{
    protected $table = 'profil_penyedia';
    protected $primaryKey = 'id_pengguna';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'bio',
        'status_verifikasi',
    ];

    protected $casts = [
        'status_verifikasi' => 'boolean',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function jasa()
    {
        return $this->hasMany(Jasa::class, 'id_penyedia', 'id_pengguna');
    }

    public function portfolio()
    {
        return $this->hasMany(Portfolio::class, 'id_penyedia', 'id_pengguna');
    }
}