@extends('layouts.penyedia')

@section('title', 'Daftar Jasa Saya')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Daftar Jasa Saya</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $daftarJasa->count() }} jasa yang kamu tawarkan kepada pemesan.</p>
    </div>

    <a href="{{ route('penyedia.jasa.create') }}"
       class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
        + Tambah Jasa
    </a>
</div>

@if ($daftarJasa->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
        <p class="text-gray-600 font-medium">Kamu belum menambahkan jasa apa pun.</p>
        <a href="{{ route('penyedia.jasa.create') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-[#7A1C33] text-white text-sm font-semibold">
            Tambah Jasa Pertama
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($daftarJasa as $jasa)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm flex flex-col justify-between">
                <div>
                    <div class="w-full h-40 bg-[#F5E6DC] overflow-hidden">
                        @if ($jasa->gambar_sampul)
                            <img src="{{ asset('storage/' . $jasa->gambar_sampul) }}" alt="{{ $jasa->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-xs font-bold uppercase tracking-wider text-[#7A1C33]/70">
                                {{ $jasa->kategori->nama_kategori }}
                            </div>
                        @endif
                    </div>

                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F5E6DC] text-[#7A1C33]">
                                {{ $jasa->kategori->nama_kategori }}
                            </span>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $jasa->status_jasa === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }} capitalize">
                                {{ $jasa->status_jasa }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-gray-900">{{ $jasa->judul }}</h2>
                        <p class="text-xs text-gray-500 mt-2 line-clamp-3 leading-relaxed">
                            {{ $jasa->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-4 border-t border-gray-100">
                    <p class="text-base font-bold text-[#7A1C33] mb-3">
                        Rp {{ number_format($jasa->harga, 0, ',', '.') }}
                        <span class="text-xs font-normal text-gray-400">/ proyek</span>
                    </p>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('penyedia.jasa.edit', $jasa->id_jasa) }}"
                           class="py-2 rounded-xl border border-gray-300 text-center text-xs font-semibold text-gray-700 hover:bg-gray-50">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('penyedia.jasa.destroy', $jasa->id_jasa) }}"
                              onsubmit="return confirm('Yakin ingin menghapus atau menonaktifkan jasa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection