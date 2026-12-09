@extends($layout)

@section('title', 'Laporan Masalah')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Kirim Laporan -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm h-fit">
        <h1 class="text-xl font-bold text-gray-900">Laporkan Masalah</h1>
        <p class="text-xs text-gray-500 mt-1 mb-5">
            Sampaikan kendala transaksi, pelanggaran layanan, atau masalah akun agar segera ditindaklanjuti oleh Admin.
        </p>

        <form method="POST" action="{{ route('laporan.store') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Masalah</label>
                <textarea name="deskripsi" rows="5"
                          placeholder="Jelaskan kronologi atau detail masalah yang kamu alami..."
                          class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} text-sm focus:outline-none focus:border-[#7A1C33]">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                Kirim Laporan
            </button>
        </form>
    </div>

    <!-- Riwayat Laporan Pengguna -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Riwayat Laporan Saya ({{ $daftarLaporan->count() }})</h2>

        @if ($daftarLaporan->isEmpty())
            <p class="text-sm text-gray-500 text-center py-10">Kamu belum pernah mengirimkan laporan masalah.</p>
        @else
            <div class="space-y-3">
                @foreach ($daftarLaporan as $laporan)
                    <div class="p-4 rounded-xl border border-gray-100 bg-[#FDF8F5]">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $laporan->status_laporan === 'ditangani' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }} capitalize">
                                {{ $laporan->status_laporan }}
                            </span>
                            <span class="text-xs text-gray-400">
                                {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-800 leading-relaxed">{{ $laporan->deskripsi }}</p>

                        @if ($laporan->status_laporan === 'ditangani' && $laporan->penangan)
                            <p class="text-xs text-green-700 mt-2 font-medium">
                                Ditangani oleh: {{ $laporan->penangan->nama }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection