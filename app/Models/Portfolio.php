<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $table = 'portfolio';
    protected $primaryKey = 'id_portfolio';
    public $timestamps = false;

    protected $fillable = [
        'id_penyedia',
        'judul',
        'path_file',
    ];

    public function penyedia()
    {
        return $this->belongsTo(ProfilPenyedia::class, 'id_penyedia', 'id_pengguna');
    }
}