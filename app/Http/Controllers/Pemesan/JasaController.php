<?php

namespace App\Http\Controllers\Pemesan;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JasaController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        $query = Jasa::with(['kategori', 'penyedia.pengguna', 'penyedia.portfolio'])
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('status_jasa', 'aktif')
            ->whereHas('penyedia.pengguna', fn ($q) => $q->where('status_akun', 'aktif'));

        if ($request->filled('q')) {
            $kataKunci = trim($request->input('q'));
            $query->where(function ($sub) use ($kataKunci) {
                $sub->where('judul', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->input('kategori'));
        }

        if ($request->filled('harga_min') && is_numeric($request->input('harga_min'))) {
            $query->where('harga', '>=', (float) $request->input('harga_min'));
        }

        if ($request->filled('harga_max') && is_numeric($request->input('harga_max'))) {
            $query->where('harga', '<=', (float) $request->input('harga_max'));
        }

        $daftarJasa = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('pemesan.jasa.index', compact('daftarKategori', 'daftarJasa'));
    }

    public function show(Jasa $jasa): View
    {
        $jasa->load([
            'kategori',
            'penyedia.pengguna',
            'penyedia.portfolio',
            'ulasan.pesanan.pemesan',
        ]);

        abort_if(
            $jasa->status_jasa !== 'aktif' || $jasa->penyedia->pengguna->status_akun !== 'aktif',
            404
        );

        $rataRataRating = $jasa->ulasan->avg('rating');
        $jumlahUlasan = $jasa->ulasan->count();

        return view('pemesan.jasa.show', compact('jasa', 'rataRataRating', 'jumlahUlasan'));
    }
}