@extends('layouts.pemesan')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Banner -->
    <section class="rounded-2xl bg-gradient-to-br from-[#7A1C33] to-[#5E1426] text-white px-6 py-10 sm:px-10 sm:py-14 mb-9 shadow-sm">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold max-w-xl leading-tight">
            Butuh bantuan tugas atau proyek? Cari sesama mahasiswa.
        </h1>
        <p class="text-sm sm:text-base text-white/85 mt-3 max-w-lg leading-relaxed">
            Desain, les privat, penulisan, sampai pemrograman. Semua dari kampusmu sendiri.
        </p>
        <a href="{{ route('pemesan.jasa.index') }}"
           class="inline-block mt-6 px-5 py-2.5 rounded-xl bg-white text-[#7A1C33] text-sm font-semibold hover:bg-[#FDF8F5] transition">
            Jelajahi Semua Jasa
        </a>
    </section>

    <!-- Bagian Kategori -->
    <section class="mb-10">
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4">Kategori</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            @forelse ($daftarKategori as $kategori)
                @php
                    $gambarKategori = \App\Support\GambarJasaHelper::urlKategori($kategori->nama_kategori);
                @endphp

                <a href="{{ route('pemesan.jasa.index', ['kategori' => $kategori->id_kategori]) }}"
                   class="group relative block h-24 sm:h-28 rounded-xl overflow-hidden bg-gray-950 shadow-sm">
                    @if ($gambarKategori)
                        <img src="{{ $gambarKategori }}"
                             alt="{{ $kategori->nama_kategori }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <!-- Warna hitam polos jika gambar belum ada (seperti kartu Lainnya) -->
                        <div class="w-full h-full bg-gradient-to-br from-neutral-900 to-black"></div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent"></div>

                    <span class="absolute bottom-2.5 left-3 right-3 text-xs sm:text-sm font-semibold text-white leading-snug">
                        {{ $kategori->nama_kategori }}
                    </span>
                </a>
            @empty
                <p class="col-span-full text-sm text-gray-500">Belum ada kategori tersedia.</p>
            @endforelse
        </div>
    </section>

    <!-- Bagian Jasa Populer -->
    <section>
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Jasa Populer</h2>
            <a href="{{ route('pemesan.jasa.index', ['urutkan' => 'populer']) }}"
               class="text-xs sm:text-sm font-semibold text-[#7A1C33] hover:underline shrink-0">
                Lihat semua
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            @forelse ($jasaPopuler as $jasa)
                @php
                    $gambarJasa = \App\Support\GambarJasaHelper::urlJasa($jasa);
                @endphp

                <a href="{{ route('pemesan.jasa.show', $jasa) }}"
                   class="group bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <!-- Thumbnail Jasa -->
                    <div class="aspect-[5/4] w-full bg-[#EFE2DA] overflow-hidden">
                        @if ($gambarJasa)
                            <img src="{{ $gambarJasa }}"
                                 alt="{{ $jasa->judul }}"
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center px-3 text-center text-xs font-bold uppercase tracking-wide text-[#7A1C33]/80">
                                {{ $jasa->kategori->nama_kategori ?? 'JasaKampus' }}
                            </div>
                        @endif
                    </div>

                    <!-- Isi Kartu -->
                    <div class="p-3.5 flex flex-col flex-1">
                        <p class="text-[11px] font-medium text-gray-500 truncate">
                            {{ $jasa->kategori->nama_kategori ?? 'Umum' }}
                        </p>
                        <h3 class="text-sm font-bold text-gray-900 mt-0.5 line-clamp-2 leading-snug">
                            {{ $jasa->judul }}
                        </h3>

                        <div class="mt-auto pt-3">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="w-5 h-5 rounded-full bg-[#7A1C33] text-white text-[10px] font-bold flex items-center justify-center shrink-0 uppercase">
                                        {{ substr($jasa->penyedia->nama ?? 'P', 0, 1) }}
                                    </span>
                                    <span class="text-gray-600 truncate">
                                        {{ $jasa->penyedia->nama ?? 'Penyedia' }}
                                    </span>
                                </div>

                                <span class="font-semibold text-amber-500 shrink-0">
                                    &#9733; {{ $jasa->ulasan_avg_rating ? number_format($jasa->ulasan_avg_rating, 1) : 'Baru' }}
                                </span>
                            </div>

                            <div class="mt-2.5 pt-2.5 border-t border-gray-100 flex items-end justify-between gap-2">
                                <div>
                                    <p class="text-[10px] text-gray-400">Mulai dari</p>
                                    <p class="text-sm font-bold text-[#7A1C33]">
                                        Rp {{ number_format($jasa->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                                <span class="text-[10px] text-gray-400 shrink-0">
                                    {{ $jasa->pesanan_count ?? 0 }}x dipesan
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-gray-500">Belum ada jasa tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection