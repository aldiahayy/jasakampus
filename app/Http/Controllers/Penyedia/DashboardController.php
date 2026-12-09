<?php

namespace App\Http\Controllers\Penyedia;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Pesanan;
use App\Models\ProfilPenyedia;
use App\Models\Ulasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $idPenyedia = Auth::id();
        $profil = ProfilPenyedia::findOrFail($idPenyedia);

        $pesananBaru = Pesanan::whereHas('jasa', fn ($q) => $q->where('id_penyedia', $idPenyedia))
            ->where('status', 'menunggu')
            ->count();

        $pesananDiproses = Pesanan::whereHas('jasa', fn ($q) => $q->where('id_penyedia', $idPenyedia))
            ->where('status', 'diproses')
            ->count();

        $jumlahJasa = Jasa::where('id_penyedia', $idPenyedia)
            ->where('status_jasa', 'aktif')
            ->count();

        $rataRataRating = Ulasan::whereHas('pesanan.jasa', fn ($q) => $q->where('id_penyedia', $idPenyedia))
            ->avg('rating');

        $pesananMasuk = Pesanan::with(['pemesan', 'jasa'])
            ->whereHas('jasa', fn ($q) => $q->where('id_penyedia', $idPenyedia))
            ->orderByDesc('tanggal_pesan')
            ->limit(5)
            ->get();

        return view('penyedia.dashboard', compact(
            'profil',
            'pesananBaru',
            'pesananDiproses',
            'jumlahJasa',
            'rataRataRating',
            'pesananMasuk'
        ));
    }
}