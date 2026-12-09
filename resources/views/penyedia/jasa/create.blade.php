@extends('layouts.penyedia')

@section('title', 'Tambah Jasa')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Jasa</h1>
            <p class="text-sm text-gray-500 mt-1">Isi detail jasa yang ingin kamu tawarkan.</p>
        </div>
        <a href="{{ route('penyedia.jasa.index') }}" class="px-4 py-2 rounded-xl border border-[#7A1C33] bg-white text-xs font-semibold text-[#7A1C33] hover:bg-[#F5E6DC]/40 transition">
            &lsaquo; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('penyedia.jasa.store') }}" enctype="multipart/form-data" class="space-y-5" novalidate>
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Jasa</label>
                <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Desain Poster & Banner"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('judul') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('judul')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori</label>
                <select name="id_kategori" class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('id_kategori') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} bg-white focus:outline-none focus:border-[#7A1C33]">
                    <option value="">Pilih kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}>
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
                    <input type="number" name="harga" value="{{ old('harga', 100000) }}" min="1" step="500"
                           class="w-full px-4 py-2.5 focus:outline-none">
                </div>
                @error('harga')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @else
                    <p class="text-xs text-gray-400 mt-1">Harga per proyek atau per pertemuan.</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                <textarea id="deskripsiInput" name="deskripsi" rows="4" maxlength="600"
                          placeholder="Jelaskan apa saja yang kamu tawarkan, proses pengerjaan, dan lama pengerjaan."
                          oninput="document.getElementById('charCount').textContent = this.value.length + '/600 karakter'"
                          class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">{{ old('deskripsi') }}</textarea>
                <div class="flex items-center justify-between mt-1">
                    @error('deskripsi')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @else
                        <span></span>
                    @enderror
                    <p id="charCount" class="text-xs text-gray-400">{{ strlen(old('deskripsi', '')) }}/600 karakter</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Portofolio</label>
                <label for="fotoInput"
                       class="block cursor-pointer rounded-2xl border-2 border-dashed {{ $errors->has('foto') || $errors->has('foto.*') ? 'border-red-400 bg-red-50/30' : 'border-[#D8B4A0] bg-[#FDF8F5]' }} p-6 text-center hover:bg-[#F5E6DC]/40 transition">
                    <div class="flex items-center justify-center gap-2 text-[#7A1C33] font-bold text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Klik untuk upload foto</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Maksimal 6 foto (JPG, PNG, atau WEBP)</p>
                    <p id="fileInfo" class="text-xs font-semibold text-[#7A1C33] mt-2 hidden"></p>
                    <input id="fotoInput" type="file" name="foto[]" accept=".jpg,.jpeg,.png,.webp" multiple class="hidden"
                           onchange="tampilkanPreviewFoto(this)">
                </label>

                <div id="previewGrid" class="grid grid-cols-3 gap-3 mt-3 hidden"></div>

                @error('foto')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                @error('foto.*')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2">
                <a href="{{ route('penyedia.jasa.index') }}"
                   class="py-3 rounded-xl border border-[#7A1C33] text-center text-sm font-semibold text-[#7A1C33] hover:bg-[#F5E6DC]/30 transition">
                    Batal
                </a>
                <button type="submit"
                        class="py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                    Simpan Jasa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function tampilkanPreviewFoto(input) {
        const grid = document.getElementById('previewGrid');
        const info = document.getElementById('fileInfo');
        grid.innerHTML = '';

        if (!input.files || input.files.length === 0) {
            grid.classList.add('hidden');
            info.classList.add('hidden');
            return;
        }

        const jumlah = Math.min(input.files.length, 6);
        info.textContent = jumlah + ' foto dipilih (akan tersimpan ke portofolio & menjadi sampul jasa)';
        info.classList.remove('hidden');
        grid.classList.remove('hidden');

        Array.from(input.files).slice(0, 6).forEach((file) => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-24 object-cover rounded-xl border border-gray-200';
                grid.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endsection