@extends('layouts.penyedia')

@section('title', 'Dashboard Penyedia')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2.5">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Halo, {{ auth()->user()->nama }}!</h1>
            @if ($profil->status_verifikasi)
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-800">Terverifikasi</span>
            @else
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-800">Menunggu Verifikasi Admin</span>
            @endif
        </div>
        <p class="text-sm text-gray-500 mt-1">Berikut ringkasan pesanan dan jasa kamu.</p>
    </div>

    <a href="{{ route('penyedia.jasa.create') }}"
       class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
        + Tambah Jasa
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="p-5 rounded-2xl bg-[#7A1C33] text-white shadow-sm">
        <p class="text-3xl font-bold">{{ $pesananBaru }}</p>
        <p class="text-xs text-pink-100 mt-1">Pesanan Baru</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $pesananDiproses }}</p>
        <p class="text-xs text-gray-500 mt-1">Pesanan Diproses</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $jumlahJasa }}</p>
        <p class="text-xs text-gray-500 mt-1">Jasa Aktif Ditawarkan</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $rataRataRating ? number_format($rataRataRating, 1) : '0.0' }}</p>
        <p class="text-xs text-gray-500 mt-1">Rating</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">Ringkasan Pesanan Masuk</h2>
        <a href="{{ route('penyedia.pesanan.index') }}" class="text-xs font-semibold text-[#7A1C33] hover:underline">Lihat semua &rsaquo;</a>
    </div>

    @if ($pesananMasuk->isEmpty())
        <p class="text-sm text-gray-500 py-6 text-center">Belum ada pesanan yang masuk.</p>
    @else
        <div class="space-y-3">
            @foreach ($pesananMasuk as $item)
                <div class="p-4 rounded-xl border border-gray-100 bg-[#FDF8F5] flex items-center justify-between">
                    <div>
                        <p class="font-bold text-gray-900 text-sm">{{ $item->jasa->judul }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">dari {{ $item->pemesan->nama }} &middot; {{ $item->tanggal_pesan->format('d M Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm text-[#7A1C33]">Rp {{ number_format($item->harga_pesanan, 0, ',', '.') }}</p>
                        <span class="inline-block mt-1 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 capitalize">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection