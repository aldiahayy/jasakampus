@extends('layouts.pemesan')

@section('title', 'Pesanan Berhasil Dikirim')

@section('content')
@php
    $bulanIndo = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $tgl = $pesanan->tanggal_pesan;
    $tanggalFormatted = $tgl->format('d') . ' ' . $bulanIndo[(int) $tgl->format('n')] . ' ' . $tgl->format('Y');
@endphp

<div class="max-w-lg mx-auto my-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-8 sm:p-10 shadow-sm text-center">
        <!-- Ikon Centang Hijau -->
        <div class="w-16 h-16 rounded-full bg-green-100 text-green-700 flex items-center justify-center mx-auto mb-5">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900">Pesanan berhasil dikirim</h1>
        <p class="text-sm text-gray-500 mt-2 max-w-sm mx-auto leading-relaxed">
            Tunggu konfirmasi dari penyedia jasa ya. Statusnya bisa kamu pantau di halaman Pesanan.
        </p>

        <!-- Ringkasan Detail Pesanan -->
        <div class="mt-8 space-y-3.5 text-left max-w-xs mx-auto text-sm">
            <div class="flex items-start justify-between gap-4">
                <span class="text-gray-400 w-24 shrink-0">Jasa</span>
                <span class="font-bold text-gray-900 flex-1">{{ $pesanan->jasa->judul }}</span>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-gray-400 w-24 shrink-0">Penyedia</span>
                <span class="font-bold text-gray-900 flex-1">{{ $pesanan->jasa->penyedia->pengguna->nama }}</span>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-gray-400 w-24 shrink-0">Total</span>
                <span class="font-bold text-gray-900 flex-1">Rp {{ number_format($pesanan->harga_pesanan, 0, ',', '.') }}</span>
            </div>

            <div class="flex items-start justify-between gap-4">
                <span class="text-gray-400 w-24 shrink-0">Tanggal</span>
                <span class="font-bold text-gray-900 flex-1">{{ $tanggalFormatted }}</span>
            </div>
        </div>

        <!-- Tombol Navigasi -->
        <div class="mt-8 flex items-center justify-center gap-3">
            <a href="{{ route('pemesan.beranda') }}"
               class="px-6 py-2.5 rounded-xl border border-[#7A1C33] text-[#7A1C33] hover:bg-[#F5E6DC]/40 text-sm font-semibold transition">
                Ke Beranda
            </a>

            <a href="{{ route('pemesan.pesanan.index') }}"
               class="px-6 py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                Lihat Pesanan
            </a>
        </div>
    </div>
</div>
@endsection