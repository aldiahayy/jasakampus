@extends('layouts.admin')

@section('title', 'Penanganan Laporan Masalah')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Laporan Masalah Pengguna</h1>
        <p class="text-sm text-gray-500 mt-1">Tinjau dan selesaikan laporan kendala dari pemesan maupun penyedia jasa.</p>
    </div>

    <div class="flex gap-2 text-xs font-semibold">
        <a href="{{ route('admin.laporan.index') }}"
           class="px-3.5 py-2 rounded-xl border {{ ! $statusFilter ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
            Semua
        </a>
        <a href="{{ route('admin.laporan.index', ['status' => 'baru']) }}"
           class="px-3.5 py-2 rounded-xl border {{ $statusFilter === 'baru' ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
            Baru
        </a>
        <a href="{{ route('admin.laporan.index', ['status' => 'ditangani']) }}"
           class="px-3.5 py-2 rounded-xl border {{ $statusFilter === 'ditangani' ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
            Ditangani
        </a>
    </div>
</div>

@if ($daftarLaporan->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center text-sm text-gray-500">
        Tidak ada data laporan masalah pada kategori ini.
    </div>
@else
    <div class="space-y-4">
        @foreach ($daftarLaporan as $laporan)
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $laporan->status_laporan === 'ditangani' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }} capitalize">
                            {{ $laporan->status_laporan }}
                        </span>
                        <span class="text-xs text-gray-400">
                            {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <p class="text-sm font-bold text-gray-900">
                        Pelapor: {{ $laporan->pelapor->nama }}
                        <span class="text-xs font-normal text-gray-500">({{ $laporan->pelapor->email }} &middot; {{ ucfirst($laporan->pelapor->peran) }})</span>
                    </p>

                    <div class="p-3.5 rounded-xl bg-[#FDF8F5] border border-gray-100 text-sm text-gray-700">
                        {{ $laporan->deskripsi }}
                    </div>

                    @if ($laporan->penangan)
                        <p class="text-xs text-green-700 font-medium">
                            Ditangani oleh Admin: {{ $laporan->penangan->nama }}
                        </p>
                    @endif
                </div>

                @if ($laporan->status_laporan === 'baru')
                    <form method="POST" action="{{ route('admin.laporan.tangani', $laporan->id_laporan) }}" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold transition">
                            Tandai Ditangani
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
@endif
@endsection