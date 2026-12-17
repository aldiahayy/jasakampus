@extends('layouts.pemesan')

@section('title', $jasa->judul)

@section('content')
<div class="mb-5">
    <a href="{{ route('pemesan.jasa.index') }}" class="text-xs font-semibold text-[#7A1C33] hover:underline">
        &lsaquo; Kembali ke Daftar Jasa
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Detail Jasa, Portofolio, & Ulasan -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
            <!-- Gambar Utama Jasa -->
            <div class="w-full h-56 sm:h-72 lg:h-80 bg-[#F5E6DC] overflow-hidden">
                @php
                $gambarJasa = \App\Support\GambarJasaHelper::urlJasa($jasa);
                @endphp

                @if ($gambarJasa)
                <img src="{{ $gambarJasa }}" alt="{{ $jasa->judul }}" class="w-full h-full object-cover object-center">
                @else
                <div class="w-full h-full flex items-center justify-center px-4 text-center text-sm font-bold uppercase tracking-wide text-[#7A1C33]/80">
                    {{ $jasa->kategori->nama_kategori ?? 'JasaKampus' }}
                </div>
                @endif
            </div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2.5 mb-3">
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#F5E6DC] text-[#7A1C33]">
                        {{ $jasa->kategori->nama_kategori }}
                    </span>
                    <span class="text-xs font-semibold text-amber-600">
                        &#9733; {{ $rataRataRating ? number_format($rataRataRating, 1) : 'Belum ada rating' }}
                        ({{ $jumlahUlasan }} ulasan)
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $jasa->judul }}</h1>
                <p class="text-2xl font-bold text-[#7A1C33] mt-3">
                    Rp {{ number_format($jasa->harga, 0, ',', '.') }}
                    <span class="text-xs font-normal text-gray-400">/ proyek</span>
                </p>

                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-2">Deskripsi Layanan</h2>
                    <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $jasa->deskripsi ?: 'Penyedia jasa belum menambahkan deskripsi detail.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Portofolio Penyedia -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Portofolio Penyedia</h2>

            @if ($jasa->penyedia->portfolio->isEmpty())
            <p class="text-sm text-gray-500">Penyedia belum mengunggah foto portofolio.</p>
            @else
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach ($jasa->penyedia->portfolio as $foto)
                <div class="border border-gray-200 rounded-xl overflow-hidden">
                    <img src="{{ asset('storage/' . $foto->path_file) }}" alt="{{ $foto->judul }}" class="w-full h-36 object-cover">
                    <p class="p-2.5 text-xs font-semibold text-gray-800 truncate">{{ $foto->judul }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Ulasan Pemesan -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Ulasan Pemesan ({{ $jumlahUlasan }})</h2>

            @if ($jasa->ulasan->isEmpty())
            <p class="text-sm text-gray-500">Belum ada ulasan untuk jasa ini.</p>
            @else
            <div class="space-y-4">
                @foreach ($jasa->ulasan as $ulasan)
                <div class="pb-4 border-b border-gray-100 last:border-b-0 last:pb-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-bold text-gray-900">{{ $ulasan->pesanan->pemesan->nama }}</p>
                        <span class="text-xs font-bold text-amber-600 shrink-0">&#9733; {{ $ulasan->rating }}/5</span>
                    </div>
                    <p class="text-sm text-gray-700 mt-1">{{ $ulasan->komentar ?: 'Tidak ada komentar tertulis.' }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Kolom Kanan: Kartu Profil Penyedia & Form Pemesanan -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Penyedia Jasa</h2>

            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#7A1C33] text-white flex items-center justify-center text-lg font-bold uppercase shrink-0">
                    {{ substr($jasa->penyedia->pengguna->nama, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-gray-900 truncate">{{ $jasa->penyedia->pengguna->nama }}</p>
                    @if ($jasa->penyedia->status_verifikasi)
                    <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-800 mt-0.5">
                        Terverifikasi
                    </span>
                    @else
                    <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 mt-0.5">
                        Belum Terverifikasi
                    </span>
                    @endif
                </div>
            </div>

            <p class="text-xs text-gray-600 mt-4 leading-relaxed">
                {{ $jasa->penyedia->bio ?: 'Penyedia jasa mahasiswa JasaKampus.' }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-900 mb-2">Ajukan Pesanan</h2>
            <p class="text-xs text-gray-500 mb-4">
                Tuliskan detail kebutuhan, tenggat waktu, atau spesifikasi tugasmu kepada penyedia jasa.
            </p>

            <form method="POST" action="{{ route('pemesan.pesanan.store', $jasa->id_jasa) }}" class="space-y-4" novalidate>
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Pesanan</label>
                    <textarea name="catatan" rows="4"
                        placeholder="Contoh: Tolong buatkan desain poster ukuran A3 tema seminar kampus, selesai hari Jumat."
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('catatan') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} text-sm focus:outline-none focus:border-[#7A1C33]">{{ old('catatan') }}</textarea>
                    @error('catatan')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="p-3 rounded-xl bg-[#FDF8F5] border border-gray-200 flex items-center justify-between text-xs">
                    <span class="text-gray-600">Total Biaya</span>
                    <span class="font-bold text-sm text-[#7A1C33]">Rp {{ number_format($jasa->harga, 0, ',', '.') }}</span>
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                    Kirim Pesanan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection