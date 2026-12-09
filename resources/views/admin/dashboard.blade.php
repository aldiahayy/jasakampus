@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Dashboard Administrator</h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas pengguna, verifikasi penyedia, dan laporan masalah JasaKampus.</p>
</div>

<!-- 5 Kartu Ringkasan -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="p-5 rounded-2xl bg-[#7A1C33] text-white shadow-sm">
        <p class="text-3xl font-bold">{{ $laporanBaru }}</p>
        <p class="text-xs text-pink-100 mt-1">Laporan Baru</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $menungguVerifikasi }}</p>
        <p class="text-xs text-gray-500 mt-1">Belum Verifikasi</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $totalPengguna }}</p>
        <p class="text-xs text-gray-500 mt-1">Total Pengguna</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $jasaAktif }}</p>
        <p class="text-xs text-gray-500 mt-1">Jasa Aktif</p>
    </div>

    <div class="p-5 rounded-2xl bg-white border border-gray-200 shadow-sm">
        <p class="text-3xl font-bold text-gray-900">{{ $totalPesanan }}</p>
        <p class="text-xs text-gray-500 mt-1">Total Pesanan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Laporan Masuk Terbaru -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">Laporan Masalah Baru</h2>
            <a href="{{ route('admin.laporan.index') }}" class="text-xs font-semibold text-[#7A1C33] hover:underline">Kelola semua &rsaquo;</a>
        </div>

        @if ($daftarLaporanBaru->isEmpty())
            <p class="text-sm text-gray-500 py-6 text-center">Tidak ada laporan baru yang perlu ditangani.</p>
        @else
            <div class="space-y-3">
                @foreach ($daftarLaporanBaru as $laporan)
                    <div class="p-4 rounded-xl bg-[#FDF8F5] border border-gray-100 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-gray-900">{{ $laporan->pelapor->nama }} ({{ $laporan->pelapor->peran }})</p>
                            <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $laporan->deskripsi }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.laporan.tangani', $laporan->id_laporan) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#7A1C33] text-white text-xs font-semibold shrink-0">
                                Tangani
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Penyedia Menunggu Verifikasi -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-gray-900">Penyedia Menunggu Verifikasi</h2>
            <a href="{{ route('admin.pengguna.index', ['peran' => 'penyedia']) }}" class="text-xs font-semibold text-[#7A1C33] hover:underline">Lihat semua &rsaquo;</a>
        </div>

        @if ($penyediaBelumVerifikasi->isEmpty())
            <p class="text-sm text-gray-500 py-6 text-center">Semua penyedia jasa sudah terverifikasi.</p>
        @else
            <div class="space-y-3">
                @foreach ($penyediaBelumVerifikasi as $profil)
                    <div class="p-4 rounded-xl bg-[#FDF8F5] border border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $profil->pengguna->nama }}</p>
                            <p class="text-xs text-gray-500">{{ $profil->pengguna->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.pengguna.verifikasi', $profil->id_pengguna) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-semibold">
                                Verifikasi
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection