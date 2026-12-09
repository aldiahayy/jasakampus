<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = Laporan::with(['pelapor', 'penangan']);

        if (in_array($statusFilter, ['baru', 'ditangani'], true)) {
            $query->where('status_laporan', $statusFilter);
        }

        $daftarLaporan = $query
            ->orderByRaw("CASE WHEN status_laporan = 'baru' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal')
            ->get();

        return view('admin.laporan.index', compact('daftarLaporan', 'statusFilter'));
    }

    public function tangani(Laporan $laporan): RedirectResponse
    {
        if ($laporan->status_laporan === 'ditangani') {
            return back()->with('error', 'Laporan ini sudah ditangani sebelumnya.');
        }

        $laporan->update([
            'status_laporan' => 'ditangani',
            'id_penangan' => Auth::id(),
        ]);

        return back()->with('success', 'Laporan masalah telah ditandai selesai ditangani.');
    }
}