<?php

namespace App\Http\Controllers\Penyedia;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = Pesanan::with(['pemesan', 'jasa', 'ulasan'])
            ->whereHas('jasa', fn ($q) => $q->where('id_penyedia', Auth::id()));

        if (in_array($statusFilter, ['menunggu', 'diproses', 'selesai', 'ditolak'], true)) {
            $query->where('status', $statusFilter);
        }

        $daftarPesanan = $query->orderByDesc('tanggal_pesan')->get();

        return view('penyedia.pesanan.index', compact('daftarPesanan', 'statusFilter'));
    }

    public function terima(Pesanan $pesanan): RedirectResponse
    {
        abort_if((int) $pesanan->jasa->id_penyedia !== (int) Auth::id(), 403);

        try {
            $pesanan->state()->terima($pesanan);
            return back()->with('success', 'Pesanan diterima dan status diubah menjadi Diproses.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tolak(Pesanan $pesanan): RedirectResponse
    {
        abort_if((int) $pesanan->jasa->id_penyedia !== (int) Auth::id(), 403);

        try {
            $pesanan->state()->tolak($pesanan);
            return back()->with('success', 'Pesanan telah ditolak.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function selesaikan(Pesanan $pesanan): RedirectResponse
    {
        abort_if((int) $pesanan->jasa->id_penyedia !== (int) Auth::id(), 403);

        try {
            $pesanan->state()->selesaikan($pesanan);
            return back()->with('success', 'Pesanan ditandai selesai.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}