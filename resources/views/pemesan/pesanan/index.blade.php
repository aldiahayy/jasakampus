@extends('layouts.pemesan')

@section('title', 'Pesanan Saya')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pesanan Saya</h1>
    <p class="text-sm text-gray-500 mt-1">Pantau status pesananmu dan berikan ulasan setelah layanan selesai.</p>
</div>

@if ($daftarPesanan->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
        <p class="text-gray-600 font-medium">Kamu belum pernah mengajukan pesanan jasa.</p>
        <a href="{{ route('pemesan.jasa.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-[#7A1C33] text-white text-sm font-semibold">
            Cari Jasa Sekarang
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach ($daftarPesanan as $pesanan)
            @php
                $badgeClass = match ($pesanan->status) {
                    'menunggu' => 'bg-amber-100 text-amber-800',
                    'diproses' => 'bg-blue-100 text-blue-800',
                    'selesai' => 'bg-green-100 text-green-800',
                    'ditolak' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $badgeClass }} capitalize">
                                {{ $pesanan->status }}
                            </span>
                            <span class="text-xs text-gray-400">
                                Dipesan pada {{ $pesanan->tanggal_pesan->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-gray-900">{{ $pesanan->jasa->judul }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Penyedia: <span class="font-semibold text-gray-700">{{ $pesanan->jasa->penyedia->pengguna->nama }}</span>
                            &middot; {{ $pesanan->jasa->kategori->nama_kategori }}
                        </p>

                        <div class="mt-3 p-3 rounded-xl bg-[#FDF8F5] border border-gray-100 text-xs text-gray-700">
                            <span class="font-semibold text-gray-900">Catatan:</span> {{ $pesanan->catatan }}
                        </div>
                    </div>

                    <div class="sm:text-right shrink-0">
                        <p class="text-xs text-gray-400">Harga Pesanan</p>
                        <p class="text-lg font-bold text-[#7A1C33]">
                            Rp {{ number_format($pesanan->harga_pesanan, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                @if ($pesanan->status === 'selesai')
                    <div class="mt-5 pt-5 border-t border-gray-100">
                        @if ($pesanan->ulasan)
                            <div class="p-4 rounded-xl bg-green-50/60 border border-green-100">
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-bold text-gray-800">Ulasan Kamu</p>
                                    <span class="text-xs font-bold text-amber-600">&#9733; {{ $pesanan->ulasan->rating }}/5</span>
                                </div>
                                <p class="text-sm text-gray-700 mt-1">{{ $pesanan->ulasan->komentar ?: 'Tidak ada komentar.' }}</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('pemesan.ulasan.store', $pesanan->id_pesanan) }}"
                                  class="bg-[#FDF8F5] p-4 rounded-xl border border-gray-200 space-y-3" novalidate>
                                @csrf
                                <p class="text-sm font-bold text-gray-900">Beri Ulasan & Rating Layanan</p>

                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Rating</label>
                                        <select name="rating" class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-white text-sm focus:outline-none focus:border-[#7A1C33]">
                                            <option value="5" selected>&#9733; 5 - Sangat Puas</option>
                                            <option value="4">&#9733; 4 - Puas</option>
                                            <option value="3">&#9733; 3 - Cukup</option>
                                            <option value="2">&#9733; 2 - Kurang</option>
                                            <option value="1">&#9733; 1 - Sangat Kurang</option>
                                        </select>
                                    </div>

                                    <div class="sm:col-span-3">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Komentar (Opsional)</label>
                                        <input type="text" name="komentar" placeholder="Ceritakan pengalamanmu menggunakan jasa ini..."
                                               class="w-full px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-sm focus:outline-none focus:border-[#7A1C33]">
                                    </div>
                                </div>

                                @error('rating')
                                    <p class="text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                @error('komentar')
                                    <p class="text-xs text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="flex justify-end">
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold">
                                        Kirim Ulasan
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
@endsection