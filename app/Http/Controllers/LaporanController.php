<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        $daftarLaporan = Laporan::with('penangan')
            ->where('id_pelapor', $pengguna->id_pengguna)
            ->orderByDesc('tanggal')
            ->get();

        $layout = $pengguna->peran === 'penyedia' ? 'layouts.penyedia' : 'layouts.pemesan';

        return view('laporan.index', compact('daftarLaporan', 'layout'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
            ],
            [
                'deskripsi.required' => 'Deskripsi masalah wajib diisi.',
                'deskripsi.min' => 'Deskripsi masalah minimal 10 karakter agar mudah ditindaklanjuti.',
                'deskripsi.max' => 'Deskripsi masalah maksimal 1000 karakter.',
            ]
        )->stopOnFirstFailure()->validate();

        Laporan::create([
            'id_pelapor' => Auth::id(),
            'id_penangan' => null,
            'deskripsi' => $validated['deskripsi'],
            'status_laporan' => 'baru',
        ]);

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan masalah berhasil dikirim dan akan segera ditinjau oleh Admin.');
    }
}