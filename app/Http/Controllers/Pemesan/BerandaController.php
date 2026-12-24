<?php

namespace App\Http\Controllers\Pemesan;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Kategori;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $daftarKategori = Kategori::orderBy('id_kategori')->take(6)->get();

        $jasaPopuler = Jasa::with(['kategori', 'penyedia'])
            ->where('status_jasa', 'aktif')
            ->whereHas('penyedia.pengguna', fn($q) => $q->where('status_akun', 'aktif'))
            ->withCount('pesanan')
            ->withAvg('ulasan', 'rating')
            ->orderByDesc('pesanan_count')
            ->orderByDesc('ulasan_avg_rating')
            ->latest()
            ->take(6)
            ->get();

        return view('pemesan.beranda', compact('daftarKategori', 'jasaPopuler'));
    }
}
