<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
    public function destroy(Pengguna $pengguna): RedirectResponse
    {
        // 1. Cegah admin menghapus akunnya sendiri atau sesama admin
        if ($pengguna->id_pengguna === Auth::id() || $pengguna->peran === 'admin') {
            return back()->with('error', 'Akun Administrator tidak dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($pengguna) {
                // Hapus profil penyedia jika peran akun adalah penyedia
                if ($pengguna->peran === 'penyedia') {
                    DB::table('profil_penyedia')
                        ->where('id_pengguna', $pengguna->id_pengguna)
                        ->delete();
                }

                // Hapus akun dari tabel pengguna
                $pengguna->delete();
            });

            return back()->with('success', "Akun {$pengguna->nama} berhasil dihapus secara permanen.");
        } catch (QueryException $e) {
            // Tangkap error jika akun masih terikat data pesanan/jasa di database
            return back()->with(
                'error',
                "Akun {$pengguna->nama} tidak dapat dihapus permanen karena masih memiliki riwayat jasa atau pesanan. Gunakan opsi Nonaktifkan akun."
            );
        }
    }
}
