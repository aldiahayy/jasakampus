<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $peranFilter = $request->query('peran');

        $query = Pengguna::with('profilPenyedia')
            ->whereIn('peran', ['pemesan', 'penyedia']);

        if (in_array($peranFilter, ['pemesan', 'penyedia'], true)) {
            $query->where('peran', $peranFilter);
        }

        $daftarPengguna = $query->orderByDesc('created_at')->get();

        return view('admin.pengguna.index', compact('daftarPengguna', 'peranFilter'));
    }

    public function toggleStatus(Pengguna $pengguna): RedirectResponse
    {
        if ((int) $pengguna->id_pengguna === (int) Auth::id() || $pengguna->peran === 'admin') {
            return back()->with('error', 'Status akun Admin tidak dapat diubah dari halaman ini.');
        }

        $statusBaru = $pengguna->status_akun === 'aktif' ? 'nonaktif' : 'aktif';
        $pengguna->update(['status_akun' => $statusBaru]);

        $pesan = $statusBaru === 'aktif'
            ? "Akun {$pengguna->nama} berhasil diaktifkan kembali."
            : "Akun {$pengguna->nama} telah dinonaktifkan.";

        return back()->with('success', $pesan);
    }

    public function verifikasiPenyedia(Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->peran !== 'penyedia' || ! $pengguna->profilPenyedia) {
            return back()->with('error', 'Pengguna ini bukan penyedia jasa.');
        }

        $statusBaru = ! $pengguna->profilPenyedia->status_verifikasi;
        $pengguna->profilPenyedia->update(['status_verifikasi' => $statusBaru]);

        $pesan = $statusBaru
            ? "Penyedia {$pengguna->nama} berhasil diverifikasi."
            : "Status verifikasi {$pengguna->nama} dicabut.";

        return back()->with('success', $pesan);
    }
}