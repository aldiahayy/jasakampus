@extends('layouts.admin')

@section('title', 'Manajemen Kategori Jasa')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Kategori -->
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm h-fit">
            <h1 class="text-xl font-bold text-gray-900">Tambah Kategori</h1>
            <p class="text-xs text-gray-500 mt-1 mb-5">Tambahkan kategori layanan baru untuk katalog JasaKampus.</p>

            <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-4" novalidate>
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Olahraga & Kesehatan"
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama_kategori') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} text-sm focus:outline-none focus:border-[#7A1C33]">
                    @error('nama_kategori')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                    Simpan Kategori
                </button>
            </form>
        </div>

        <!-- Daftar Kategori -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">Daftar Kategori Jasa ({{ $daftarKategori->count() }})</h2>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-640px">
                        <thead>
                            <tr class="border-b border-gray-200 bg-[#FDF8F5] text-xs font-bold uppercase text-gray-500">
                                <th class="py-3 px-6">Nama Kategori</th>
                                <th class="py-3 px-6">Jumlah Jasa</th>
                                <th class="py-3 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach ($daftarKategori as $kategori)
                                <tr>
                                    <td class="py-3.5 px-6 font-semibold text-gray-900">{{ $kategori->nama_kategori }}</td>
                                    <td class="py-3.5 px-6 text-gray-600">{{ $kategori->jasa_count }} layanan</td>
                                    <td class="py-3.5 px-6 text-right">
                                        <form method="POST"
                                            action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}"
                                            onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-semibold text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
