<?php

namespace App\States\Pesanan;

use App\Models\Pesanan;

class MenungguState extends PesananState
{
    public function terima(Pesanan $pesanan): void
    {
        $pesanan->update(['status' => 'diproses']);
    }

    public function tolak(Pesanan $pesanan): void
    {
        $pesanan->update(['status' => 'ditolak']);
    }
}