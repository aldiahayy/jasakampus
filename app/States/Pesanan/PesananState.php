<?php

namespace App\States\Pesanan;

use App\Models\Pesanan;
use DomainException;

abstract class PesananState
{
    public function terima(Pesanan $pesanan): void
    {
        throw new DomainException("Pesanan dengan status '{$pesanan->status}' tidak dapat diterima.");
    }

    public function tolak(Pesanan $pesanan): void
    {
        throw new DomainException("Pesanan dengan status '{$pesanan->status}' tidak dapat ditolak.");
    }

    public function selesaikan(Pesanan $pesanan): void
    {
        throw new DomainException("Pesanan dengan status '{$pesanan->status}' tidak dapat diselesaikan.");
    }
}