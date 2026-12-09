@extends('layouts.penyedia')

@section('title', 'Profil Penyedia')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex items-center gap-4">
        <div class="w-16 h-16 rounded-full bg-[#7A1C33] text-white flex items-center justify-center text-2xl font-bold uppercase">
            {{ substr($pengguna->nama, 0, 1) }}
        </div>
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-xl font-bold text-gray-900">{{ $pengguna->nama }}</h1>
                @if ($profil->status_verifikasi)
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Terverifikasi</span>
                @else
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">Belum Terverifikasi</span>
                @endif
            </div>
            <p class="text-sm text-gray-500">{{ $pengguna->email }}</p>
            <p class="text-xs text-gray-600 mt-1">
                Rating: <span class="font-bold text-gray-900">{{ $rataRataRating ? number_format($rataRataRating, 1) : '0.0' }}</span>
                ({{ $ulasanDiterima->count() }} ulasan)
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 mb-3">Tentang Saya</h2>
        <form method="POST" action="{{ route('penyedia.profil.updateBio') }}" class="space-y-3" novalidate>
            @csrf
            @method('PUT')
            <textarea name="bio" rows="3" placeholder="Tuliskan keahlian, jurusan, atau pengalamanmu sebagai penyedia jasa..."
                      class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('bio') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} text-sm focus:outline-none focus:border-[#7A1C33]">{{ old('bio', $profil->bio) }}</textarea>
            @error('bio')
                <p class="text-xs text-red-600">{{ $message }}</p>
            @enderror
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold">
                    Simpan Bio
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Portofolio</h2>
        <p class="text-xs text-gray-500 mb-4">Unggah hasil karyamu (JPG, PNG, atau WEBP, maks 2MB) agar lebih dipercaya pemesan.</p>

        <form method="POST" action="{{ route('penyedia.portfolio.store') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-[#FDF8F5] border border-gray-200 mb-6" novalidate>
            @csrf
            <div>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul karya portofolio"
                       class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('judul') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} bg-white text-sm focus:outline-none focus:border-[#7A1C33]">
                @error('judul')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full px-3 py-1.5 rounded-xl border {{ $errors->has('file') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} bg-white text-xs">
                @error('file')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-start">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold">
                    + Tambah Foto
                </button>
            </div>
        </form>

        @if ($profil->portfolio->isEmpty())
            <p class="text-sm text-gray-500 text-center py-6">Belum ada foto portofolio.</p>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($profil->portfolio as $foto)
                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white">
                        <img src="{{ asset('storage/' . $foto->path_file) }}" alt="{{ $foto->judul }}" class="w-full h-36 object-cover">
                        <div class="p-3 flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold text-gray-800 truncate">{{ $foto->judul }}</p>
                            <form method="POST" action="{{ route('penyedia.portfolio.destroy', $foto->id_portfolio) }}"
                                  onsubmit="return confirm('Hapus foto portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Ulasan Pemesan</h2>
        @if ($ulasanDiterima->isEmpty())
            <p class="text-sm text-gray-500">Belum ada ulasan dari pemesan.</p>
        @else
            <div class="space-y-4">
                @foreach ($ulasanDiterima as $ulasan)
                    <div class="pb-4 border-b border-gray-100 last:border-b-0 last:pb-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-bold text-gray-900">{{ $ulasan->pesanan->pemesan->nama }}</p>
                            <span class="text-xs font-bold text-amber-500">Rating: {{ $ulasan->rating }}/5</span>
                        </div>
                        <p class="text-xs text-gray-400">{{ $ulasan->pesanan->jasa->judul }}</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $ulasan->komentar }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection