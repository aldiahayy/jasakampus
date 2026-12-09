<?php

namespace App\Http\Controllers\Pemesan;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $daftarPesanan = Pesanan::with(['jasa.kategori', 'jasa.penyedia.pengguna', 'ulasan'])
            ->where('id_pemesan', Auth::id())
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view('pemesan.pesanan.index', compact('daftarPesanan'));
    }

    public function store(Request $request, Jasa $jasa): RedirectResponse
    {
        $jasa->load('penyedia.pengguna');

        abort_if(
            $jasa->status_jasa !== 'aktif' || $jasa->penyedia->pengguna->status_akun !== 'aktif',
            404
        );

        $validated = Validator::make(
            $request->all(),
            [
                'catatan' => ['required', 'string', 'max:1000'],
            ],
            [
                'catatan.required' => 'Catatan atau detail kebutuhan pesanan wajib diisi.',
                'catatan.max' => 'Catatan pesanan maksimal 1000 karakter.',
            ]
        )->stopOnFirstFailure()->validate();

        $pesanan = Pesanan::create([
            'id_pemesan' => Auth::id(),
            'id_jasa' => $jasa->id_jasa,
            'catatan' => $validated['catatan'],
            'harga_pesanan' => $jasa->harga,
            'status' => 'menunggu',
        ]);

        return redirect()->route('pemesan.pesanan.sukses', $pesanan->id_pesanan);
    }

    public function sukses(Pesanan $pesanan): View
    {
        abort_if((int) $pesanan->id_pemesan !== (int) Auth::id(), 403);

        $pesanan->load(['jasa.penyedia.pengguna']);

        return view('pemesan.pesanan.sukses', compact('pesanan'));
    }
}