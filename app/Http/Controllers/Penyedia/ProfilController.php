<?php

namespace App\Http\Controllers\Penyedia;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Portfolio;
use App\Models\ProfilPenyedia;
use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();
        $profil = ProfilPenyedia::with('portfolio')->findOrFail($pengguna->id_pengguna);

        $ulasanDiterima = Ulasan::with(['pesanan.pemesan', 'pesanan.jasa'])
            ->whereHas('pesanan.jasa', fn ($q) => $q->where('id_penyedia', $pengguna->id_pengguna))
            ->orderByDesc('tanggal')
            ->get();

        $rataRataRating = $ulasanDiterima->avg('rating');

        return view('penyedia.profil', compact(
            'pengguna',
            'profil',
            'ulasanDiterima',
            'rataRataRating'
        ));
    }

    public function updateBio(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'bio' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'bio.max' => 'Deskripsi diri maksimal 1000 karakter.',
            ]
        )->stopOnFirstFailure()->validate();

        ProfilPenyedia::where('id_pengguna', Auth::id())->update([
            'bio' => $validated['bio'] ?? null,
        ]);

        return redirect()
            ->route('penyedia.profil.index')
            ->with('success', 'Deskripsi diri berhasil diperbarui.');
    }

    public function storePortfolio(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'judul' => ['required', 'string', 'max:100'],
                'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'judul.required' => 'Judul karya portofolio wajib diisi.',
                'judul.max' => 'Judul karya maksimal 100 karakter.',
                'file.required' => 'File gambar portofolio wajib dipilih.',
                'file.image' => 'File yang diunggah harus berupa gambar.',
                'file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        )->stopOnFirstFailure()->validate();

        $path = $request->file('file')->store('portfolio', 'public');

        Portfolio::create([
            'id_penyedia' => Auth::id(),
            'judul' => $validated['judul'],
            'path_file' => $path,
        ]);

        return redirect()
            ->route('penyedia.profil.index')
            ->with('success', 'Foto portofolio berhasil ditambahkan.');
    }

    public function destroyPortfolio(Portfolio $portfolio): RedirectResponse
    {
        abort_if($portfolio->id_penyedia !== Auth::id(), 403);

        if ($portfolio->path_file && Storage::disk('public')->exists($portfolio->path_file)) {
            Storage::disk('public')->delete($portfolio->path_file);
        }

        $portfolio->delete();

        return redirect()
            ->route('penyedia.profil.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}