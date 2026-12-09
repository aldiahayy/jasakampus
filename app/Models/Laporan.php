<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $timestamps = false;

    protected $fillable = [
        'id_pelapor',
        'id_penangan',
        'deskripsi',
        'status_laporan',
    ];

    public function pelapor()
    {
        return $this->belongsTo(Pengguna::class, 'id_pelapor', 'id_pengguna');
    }

    public function penangan()
    {
        return $this->belongsTo(Pengguna::class, 'id_penangan', 'id_pengguna');
    }
}