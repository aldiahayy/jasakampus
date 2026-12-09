<?php

namespace App\States\Pesanan;

use App\Models\Pesanan;

class DiprosesState extends PesananState
{
    public function selesaikan(Pesanan $pesanan): void
    {
        $pesanan->update(['status' => 'selesai']);
    }
}