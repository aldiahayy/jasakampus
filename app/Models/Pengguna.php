<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'password_hash',
        'peran',
        'status_akun',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function profilPenyedia()
    {
        return $this->hasOne(ProfilPenyedia::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesananDibuat()
    {
        return $this->hasMany(Pesanan::class, 'id_pemesan', 'id_pengguna');
    }

    public function laporanDikirim()
    {
        return $this->hasMany(Laporan::class, 'id_pelapor', 'id_pengguna');
    }

    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }
}