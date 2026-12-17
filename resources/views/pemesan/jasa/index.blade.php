@extends('layouts.pemesan')

@section('title', 'Beranda')

@section('content')
<div class="mb-5">
    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
        {{ request()->filled('q') || request()->filled('kategori') || request()->filled('harga_min') || request()->filled('harga_max') ? 'Hasil Pencarian' : 'Jasa Tersedia' }}
    </h1>
    <p class="text-xs text-gray-500 mt-0.5">{{ $daftarJasa->total() }} jasa ditemukan</p>
</div>

<div class="flex flex-col lg:flex-row gap-6 items-start">
    <!-- Sidebar Filter Kiri -->
    <aside class="w-full lg:w-60 shrink-0 bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <h2 class="text-sm font-bold text-gray-900 mb-4">Filter</h2>

        <form method="GET" action="{{ url()->current() }}" class="space-y-4">
            @if (request('q'))
                <input type="hidden" name="q" value="{{ request('q') }}">
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kategori</label>
                <select name="kategori" onchange="this.form.submit()"
                        class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-white text-xs text-gray-800 focus:outline-none focus:border-[#7A1C33]">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga minimum</label>
                <input type="number" name="harga_min" value="{{ request('harga_min') }}" min="0" placeholder="0"
                       class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#7A1C33]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Harga maksimum</label>
                <input type="number" name="harga_max" value="{{ request('harga_max') }}" min="0" placeholder="Tanpa batas"
                       class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs focus:outline-none focus:border-[#7A1C33]">
            </div>

            <button type="submit"
                    class="w-full py-2 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold transition">
                Terapkan Filter
            </button>

            @if (request()->hasAny(['q', 'kategori', 'harga_min', 'harga_max']) && collect(request()->only(['q', 'kategori', 'harga_min', 'harga_max']))->filter()->isNotEmpty())
                <a href="{{ url()->current() }}" class="block text-center text-xs font-semibold text-[#7A1C33] hover:underline">
                    Reset Filter
                </a>
            @endif
        </form>
    </aside>

    <!-- Grid Kartu Jasa Kanan -->
    <div class="flex-1 w-full">
        @if ($daftarJasa->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
                <p class="text-sm font-semibold text-gray-700">Tidak ada jasa yang sesuai dengan filter saat ini.</p>
                <a href="{{ url()->current() }}" class="inline-block mt-2 text-xs font-semibold text-[#7A1C33] hover:underline">
                    Tampilkan semua jasa
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($daftarJasa as $jasa)
                    <a href="{{ route('pemesan.jasa.show', $jasa->id_jasa) }}"
                       class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:border-[#7A1C33] hover:shadow-md transition flex flex-col justify-between group">
                        <div>
                           <!-- Gambar dari Portfolio atau Fallback Folder public/img/ -->
                            <div class="w-full h-36 bg-[#F5E6DC] overflow-hidden">
                                @php
                                    $gambarJasa = \App\Support\GambarJasaHelper::urlJasa($jasa);
                                @endphp

                                @if ($gambarJasa)
                                    <img src="{{ $gambarJasa }}" alt="{{ $jasa->judul }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#7A1C33]/70 px-4 text-center">
                                        <span class="text-xs font-bold uppercase tracking-wider">{{ $jasa->kategori->nama_kategori ?? 'JasaKampus' }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3.5">
                                <p class="text-[11px] text-gray-400 font-medium">{{ $jasa->kategori->nama_kategori }}</p>
                                <h2 class="text-sm font-bold text-gray-900 mt-0.5 line-clamp-1">{{ $jasa->judul }}</h2>

                                <div class="flex items-center justify-between gap-2 mt-3">
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        <div class="w-5 h-5 rounded-full bg-[#7A1C33] text-white flex items-center justify-center text-[10px] font-bold uppercase shrink-0">
                                            {{ substr($jasa->penyedia->pengguna->nama, 0, 1) }}
                                        </div>
                                        <span class="text-xs text-gray-600 truncate">{{ $jasa->penyedia->pengguna->nama }}</span>
                                    </div>

                                    <span class="text-xs font-semibold text-gray-700 shrink-0">
                                        <span class="text-amber-400">&#9733;</span>
                                        {{ $jasa->ulasan_avg_rating ? number_format($jasa->ulasan_avg_rating, 1) : 'Baru' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="px-3.5 pb-3.5 pt-2 border-t border-gray-100">
                            <p class="text-[10px] text-gray-400">Mulai dari</p>
                            <p class="text-sm font-bold text-[#7A1C33]">
                                Rp {{ number_format($jasa->harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $daftarJasa->links() }}
            </div>
        @endif
    </div>
</div>
@endsection