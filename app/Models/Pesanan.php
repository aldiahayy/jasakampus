<?php

namespace App\Models;

use App\States\Pesanan\DiprosesState;
use App\States\Pesanan\DitolakState;
use App\States\Pesanan\MenungguState;
use App\States\Pesanan\PesananState;
use App\States\Pesanan\SelesaiState;
use DomainException;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    const CREATED_AT = 'tanggal_pesan';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'id_pemesan',
        'id_jasa',
        'catatan',
        'harga_pesanan',
        'status',
    ];

    protected $casts = [
        'harga_pesanan' => 'decimal:2',
    ];

    public function state(): PesananState
    {
        return match ($this->status) {
            'menunggu' => new MenungguState(),
            'diproses' => new DiprosesState(),
            'selesai' => new SelesaiState(),
            'ditolak' => new DitolakState(),
            default => throw new DomainException("Status pesanan tidak dikenali: {$this->status}"),
        };
    }

    public function pemesan()
    {
        return $this->belongsTo(Pengguna::class, 'id_pemesan', 'id_pengguna');
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class, 'id_jasa', 'id_jasa');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class, 'id_pesanan', 'id_pesanan');
    }
}