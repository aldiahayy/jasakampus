<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\ProfilPenyedia;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPengguna = Pengguna::whereIn('peran', ['pemesan', 'penyedia'])->count();
        $menungguVerifikasi = ProfilPenyedia::where('status_verifikasi', false)->count();
        $jasaAktif = Jasa::where('status_jasa', 'aktif')->count();
        $totalPesanan = Pesanan::count();
        $laporanBaru = Laporan::where('status_laporan', 'baru')->count();

        $daftarLaporanBaru = Laporan::with('pelapor')
            ->where('status_laporan', 'baru')
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        $penyediaBelumVerifikasi = ProfilPenyedia::with('pengguna')
            ->where('status_verifikasi', false)
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'menungguVerifikasi',
            'jasaAktif',
            'totalPesanan',
            'laporanBaru',
            'daftarLaporanBaru',
            'penyediaBelumVerifikasi'
        ));
    }
}