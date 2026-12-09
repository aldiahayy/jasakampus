@extends('layouts.penyedia')

@section('title', 'Pesanan Masuk')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pesanan Masuk</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola pesanan yang diajukan oleh pemesan jasa.</p>
    </div>

    <div class="flex flex-wrap gap-2 text-xs font-semibold">
        <a href="{{ route('penyedia.pesanan.index') }}"
           class="px-3 py-1.5 rounded-xl border {{ ! $statusFilter ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
            Semua
        </a>
        @foreach (['menunggu', 'diproses', 'selesai', 'ditolak'] as $st)
            <a href="{{ route('penyedia.pesanan.index', ['status' => $st]) }}"
               class="px-3 py-1.5 rounded-xl border capitalize {{ $statusFilter === $st ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
                {{ $st }}
            </a>
        @endforeach
    </div>
</div>

@if ($daftarPesanan->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center text-sm text-gray-500">
        Belum ada pesanan pada kategori status ini.
    </div>
@else
    <div class="space-y-4">
        @foreach ($daftarPesanan as $pesanan)
            @php
                $badgeClass = match ($pesanan->status) {
                    'menunggu' => 'bg-amber-100 text-amber-800',
                    'diproses' => 'bg-blue-100 text-blue-800',
                    'selesai' => 'bg-green-100 text-green-800',
                    'ditolak' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };
            @endphp

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $badgeClass }} capitalize">
                                {{ $pesanan->status }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $pesanan->tanggal_pesan->format('d M Y, H:i') }}</span>
                        </div>

                        <h2 class="text-lg font-bold text-gray-900">{{ $pesanan->jasa->judul }}</h2>
                        <p class="text-xs text-gray-600">
                            Pemesan: <span class="font-bold">{{ $pesanan->pemesan->nama }}</span> ({{ $pesanan->pemesan->email }})
                        </p>

                        <div class="mt-3 p-3.5 rounded-xl bg-[#FDF8F5] border border-gray-100 text-xs text-gray-700">
                            <span class="font-semibold text-gray-900">Catatan Pemesan:</span> {{ $pesanan->catatan }}
                        </div>
                    </div>

                    <div class="flex flex-col md:items-end justify-between gap-3 shrink-0">
                        <p class="text-lg font-bold text-[#7A1C33]">
                            Rp {{ number_format($pesanan->harga_pesanan, 0, ',', '.') }}
                        </p>

                        @if ($pesanan->status === 'menunggu')
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('penyedia.pesanan.terima', $pesanan->id_pesanan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-xs font-semibold">
                                        Terima Pesanan
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('penyedia.pesanan.tolak', $pesanan->id_pesanan) }}"
                                      onsubmit="return confirm('Tolak pesanan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-4 py-2 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @elseif ($pesanan->status === 'diproses')
                            <form method="POST" action="{{ route('penyedia.pesanan.selesaikan', $pesanan->id_pesanan) }}"
                                  onsubmit="return confirm('Tandai pesanan ini telah selesai dikerjakan?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2 rounded-xl bg-green-600 hover:bg-green-700 text-white text-xs font-semibold">
                                    Tandai Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection