<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    protected $table = 'jasa';
    protected $primaryKey = 'id_jasa';

    protected $fillable = [
        'id_penyedia',
        'id_kategori',
        'judul',
        'deskripsi',
        'harga',
        'status_jasa',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function getGambarSampulAttribute(): ?string
    {
        $portfolios = $this->penyedia?->portfolio ?? collect();

        $cocokJudul = $portfolios->firstWhere('judul', $this->judul);
        if ($cocokJudul) {
            return $cocokJudul->path_file;
        }

        return $portfolios->first()?->path_file;
    }

    public function penyedia()
    {
        return $this->belongsTo(ProfilPenyedia::class, 'id_penyedia', 'id_pengguna');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_jasa', 'id_jasa');
    }

    public function ulasan()
    {
        return $this->hasManyThrough(
            Ulasan::class,
            Pesanan::class,
            'id_jasa',
            'id_pesanan',
            'id_jasa',
            'id_pesanan'
        );
    }
}