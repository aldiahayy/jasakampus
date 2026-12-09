<?php

namespace App\Http\Controllers\Pemesan;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UlasanController extends Controller
{
    public function store(Request $request, Pesanan $pesanan): RedirectResponse
    {
        abort_if((int) $pesanan->id_pemesan !== (int) Auth::id(), 403);

        if ($pesanan->status !== 'selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan berstatus selesai.');
        }

        if ($pesanan->ulasan()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $validated = Validator::make(
            $request->all(),
            [
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'komentar' => ['nullable', 'string', 'max:500'],
            ],
            [
                'rating.required' => 'Silakan pilih rating bintang (1 sampai 5).',
                'rating.integer' => 'Rating harus berupa angka bulat.',
                'rating.min' => 'Rating minimal 1 bintang.',
                'rating.max' => 'Rating maksimal 5 bintang.',
                'komentar.max' => 'Komentar ulasan maksimal 500 karakter.',
            ]
        )->stopOnFirstFailure()->validate();

        Ulasan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return redirect()
            ->route('pemesan.pesanan.index')
            ->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }
}