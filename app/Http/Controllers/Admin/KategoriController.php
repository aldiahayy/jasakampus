<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $daftarKategori = Kategori::withCount('jasa')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.kategori.index', compact('daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori'],
            ],
            [
                'nama_kategori.required' => 'Nama kategori wajib diisi.',
                'nama_kategori.max' => 'Nama kategori maksimal 50 karakter.',
                'nama_kategori.unique' => 'Nama kategori tersebut sudah tersedia.',
            ]
        )->stopOnFirstFailure()->validate();

        Kategori::create([
            'nama_kategori' => $validated['nama_kategori'],
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->jasa()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh layanan jasa.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}