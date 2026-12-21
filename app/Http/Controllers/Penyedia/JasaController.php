<?php

namespace App\Http\Controllers\Penyedia;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class JasaController extends Controller
{
    public function index(): View
    {
        $daftarJasa = Jasa::with(['kategori', 'penyedia.portfolio'])
            ->where('id_penyedia', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('penyedia.jasa.index', compact('daftarJasa'));
    }

    public function create(): View
    {
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        return view('penyedia.jasa.create', compact('daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'judul' => ['required', 'string', 'max:150'],
                'id_kategori' => ['required', 'exists:kategori,id_kategori'],
                'harga' => ['required', 'numeric', 'min:1'],
                'deskripsi' => ['nullable', 'string', 'max:600'],
                'foto' => ['nullable', 'array', 'max:6'],
                'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'judul.required' => 'Nama jasa wajib diisi.',
                'judul.max' => 'Nama jasa maksimal 150 karakter.',
                'id_kategori.required' => 'Kategori jasa wajib dipilih.',
                'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
                'harga.required' => 'Harga jasa wajib diisi.',
                'harga.numeric' => 'Harga jasa harus berupa angka.',
                'harga.min' => 'Harga jasa minimal Rp 1.',
                'deskripsi.max' => 'Deskripsi jasa maksimal 600 karakter.',
                'foto.max' => 'Maksimal 6 foto yang dapat diunggah sekaligus.',
                'foto.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
                'foto.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            ]
        )->stopOnFirstFailure()->validate();

        Jasa::create([
            'id_penyedia' => Auth::id(),
            'id_kategori' => $validated['id_kategori'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'status_jasa' => 'aktif',
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('portfolio', 'public');

                Portfolio::create([
                    'id_penyedia' => Auth::id(),
                    'judul' => $validated['judul'],
                    'path_file' => $path,
                ]);
            }
        }

        return redirect()
            ->route('penyedia.jasa.index')
            ->with('success', 'Jasa baru berhasil ditambahkan.');
    }

    public function edit(Jasa $jasa): View
    {
        abort_if((int) $jasa->id_penyedia !== (int) Auth::id(), 403);

        $jasa->load('penyedia.portfolio');
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        return view('penyedia.jasa.edit', compact('jasa', 'daftarKategori'));
    }

    public function update(Request $request, Jasa $jasa): RedirectResponse
    {
        abort_if((int) $jasa->id_penyedia !== (int) Auth::id(), 403);

        $validated = Validator::make(
            $request->all(),
            [
                'judul' => ['required', 'string', 'max:150'],
                'id_kategori' => ['required', 'exists:kategori,id_kategori'],
                'harga' => ['required', 'numeric', 'min:1'],
                'status_jasa' => ['required', 'in:aktif,nonaktif'],
                'deskripsi' => ['nullable', 'string', 'max:600'],
                'foto' => ['nullable', 'array', 'max:6'],
                'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'judul.required' => 'Nama jasa wajib diisi.',
                'judul.max' => 'Nama jasa maksimal 150 karakter.',
                'id_kategori.required' => 'Kategori jasa wajib dipilih.',
                'id_kategori.exists' => 'Kategori yang dipilih tidak valid.',
                'harga.required' => 'Harga jasa wajib diisi.',
                'harga.numeric' => 'Harga jasa harus berupa angka.',
                'harga.min' => 'Harga jasa minimal Rp 1.',
                'status_jasa.required' => 'Status jasa wajib dipilih.',
                'status_jasa.in' => 'Status jasa tidak valid.',
                'deskripsi.max' => 'Deskripsi jasa maksimal 600 karakter.',
                'foto.max' => 'Maksimal 6 foto yang dapat diunggah sekaligus.',
                'foto.*.image' => 'Setiap file yang diunggah harus berupa gambar.',
                'foto.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            ]
        )->stopOnFirstFailure()->validate();

        $jasa->update([
            'judul' => $validated['judul'],
            'id_kategori' => $validated['id_kategori'],
            'harga' => $validated['harga'],
            'status_jasa' => $validated['status_jasa'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('portfolio', 'public');

                Portfolio::create([
                    'id_penyedia' => Auth::id(),
                    'judul' => $validated['judul'],
                    'path_file' => $path,
                ]);
            }
        }

        return redirect()
            ->route('penyedia.jasa.index')
            ->with('success', 'Informasi jasa berhasil diperbarui.');
    }

    public function destroy(Jasa $jasa): RedirectResponse
    {
        abort_if((int) $jasa->id_penyedia !== (int) Auth::id(), 403);

        DB::transaction(function () use ($jasa) {
            // Hapus semua riwayat pesanan milik jasa ini (hilang di penyedia & pemesan)
            $jasa->pesanan()->delete();

            // Hapus jasa secara permanen
            $jasa->delete();
        });

        return redirect()
            ->route('penyedia.jasa.index')
            ->with('success', 'Jasa dan seluruh riwayat pesanannya berhasil dihapus permanen.');
    }
}
