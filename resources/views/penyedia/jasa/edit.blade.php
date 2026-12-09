@extends('layouts.penyedia')

@section('title', 'Edit Jasa')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Jasa</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi layanan yang kamu tawarkan.</p>
        </div>
        <a href="{{ route('penyedia.jasa.index') }}" class="px-4 py-2 rounded-xl border border-[#7A1C33] bg-white text-xs font-semibold text-[#7A1C33] hover:bg-[#F5E6DC]/40">
            &lsaquo; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('penyedia.jasa.update', $jasa->id_jasa) }}" enctype="multipart/form-data" class="space-y-5" novalidate>
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Jasa</label>
                <input type="text" name="judul" value="{{ old('judul', $jasa->judul) }}"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('judul') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('judul')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
                <select name="id_kategori" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('id_kategori') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} bg-white focus:outline-none focus:border-[#7A1C33]">
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori', $jasa->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Harga</label>
                <div class="flex rounded-xl border {{ $errors->has('harga') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} overflow-hidden focus-within:border-[#7A1C33]">
                    <span class="px-4 py-2.5 bg-[#F5E6DC] text-[#7A1C33] font-bold text-sm">Rp</span>
                    <input type="number" name="harga" value="{{ old('harga', (int) $jasa->harga) }}" min="1" step="500"
                           class="w-full px-4 py-2.5 focus:outline-none">
                </div>
                @error('harga')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status Jasa</label>
                <select name="status_jasa" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('status_jasa') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} bg-white focus:outline-none focus:border-[#7A1C33]">
                    <option value="aktif" {{ old('status_jasa', $jasa->status_jasa) === 'aktif' ? 'selected' : '' }}>Aktif (Tampil di Pencarian)</option>
                    <option value="nonaktif" {{ old('status_jasa', $jasa->status_jasa) === 'nonaktif' ? 'selected' : '' }}>Nonaktif (Disembunyikan)</option>
                </select>
                @error('status_jasa')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="4" maxlength="600"
                          oninput="document.getElementById('editCharCount').textContent = this.value.length + '/600 karakter'"
                          class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">{{ old('deskripsi', $jasa->deskripsi) }}</textarea>
                <div class="flex items-center justify-between mt-1">
                    @error('deskripsi')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @else
                        <span></span>
                    @enderror
                    <p id="editCharCount" class="text-xs text-gray-400">{{ strlen(old('deskripsi', $jasa->deskripsi ?? '')) }}/600 karakter</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Portofolio</label>
                @if ($jasa->gambar_sampul)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Sampul saat ini:</p>
                        <img src="{{ asset('storage/' . $jasa->gambar_sampul) }}" alt="{{ $jasa->judul }}" class="w-40 h-28 object-cover rounded-xl border border-gray-200">
                    </div>
                @endif

                <label for="editFotoInput"
                       class="block cursor-pointer rounded-2xl border-2 border-dashed border-[#D8B4A0] bg-[#FDF8F5] p-5 text-center hover:bg-[#F5E6DC]/40 transition">
                    <span class="text-[#7A1C33] font-bold text-sm">Klik untuk upload foto baru</span>
                    <p class="text-xs text-gray-500 mt-1">Maksimal 6 foto (JPG, PNG, atau WEBP)</p>
                    <input id="editFotoInput" type="file" name="foto[]" accept=".jpg,.jpeg,.png,.webp" multiple class="hidden">
                </label>
                @error('foto')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                @error('foto.*')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="{{ route('penyedia.jasa.index') }}"
                   class="py-3 rounded-xl border border-[#7A1C33] text-center text-sm font-semibold text-[#7A1C33] hover:bg-[#F5E6DC]/30">
                    Batal
                </a>
                <button type="submit"
                        class="py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection