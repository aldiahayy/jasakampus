@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Verifikasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pengguna & Verifikasi Penyedia</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola status aktif akun dan verifikasi identitas penyedia jasa.</p>
        </div>

        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('admin.pengguna.index') }}"
                class="px-3.5 py-2 rounded-xl border {{ !$peranFilter ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.pengguna.index', ['peran' => 'penyedia']) }}"
                class="px-3.5 py-2 rounded-xl border {{ $peranFilter === 'penyedia' ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
                Penyedia
            </a>
            <a href="{{ route('admin.pengguna.index', ['peran' => 'pemesan']) }}"
                class="px-3.5 py-2 rounded-xl border {{ $peranFilter === 'pemesan' ? 'bg-[#7A1C33] text-white border-[#7A1C33]' : 'bg-white text-gray-600 border-gray-200' }}">
                Pemesan
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-640px">
                <thead>
                    <tr class="border-b border-gray-200 bg-[#FDF8F5] text-xs font-bold uppercase text-gray-500">
                        <th class="py-3.5 px-5">Pengguna</th>
                        <th class="py-3.5 px-5">Peran</th>
                        <th class="py-3.5 px-5">Verifikasi Penyedia</th>
                        <th class="py-3.5 px-5">Status Akun</th>
                        <th class="py-3.5 px-5 text-right">Aksi Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach ($daftarPengguna as $user)
                        <tr>
                            <!-- Kolom 1: Nama & Email -->
                            <td class="py-4 px-5">
                                <p class="font-bold text-gray-900">{{ $user->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>

                            <!-- Kolom 2: Peran -->
                            <td class="py-4 px-5">
                                <span
                                    class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F5E6DC] text-[#7A1C33] capitalize">
                                    {{ $user->peran }}
                                </span>
                            </td>

                            <!-- Kolom 3: Status Verifikasi Penyedia -->
                            <td class="py-4 px-5">
                                @if ($user->peran === 'penyedia' && $user->profilPenyedia)
                                    <span
                                        class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $user->profilPenyedia->status_verifikasi ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $user->profilPenyedia->status_verifikasi ? 'Terverifikasi' : 'Belum Verifikasi' }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- Kolom 4: Status Akun -->
                            <td class="py-4 px-5">
                                <span
                                    class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $user->status_akun === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }} capitalize">
                                    {{ $user->status_akun }}
                                </span>
                            </td>

                            <!-- Kolom 5: Seluruh Tombol Aksi Moderasi -->
                            <td class="py-4 px-5">
                                @if ($user->peran !== 'admin')
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @if ($user->peran === 'penyedia' && $user->profilPenyedia)
                                            <form method="POST"
                                                action="{{ route('admin.pengguna.verifikasi', $user->id_pengguna) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                                                    {{ $user->profilPenyedia->status_verifikasi ? 'Batal Verifikasi' : 'Verifikasi' }}
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Opsi 1: Aktifkan / Nonaktifkan -->
                                        <form method="POST"
                                            action="{{ route('admin.pengguna.toggleStatus', $user->id_pengguna) }}"
                                            onsubmit="return confirm('Ubah status aktif akun {{ $user->nama }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ $user->status_akun === 'aktif' ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-green-600 text-white hover:bg-green-700' }}">
                                                {{ $user->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <!-- Opsi 2: Hapus Permanen -->
                                        <form method="POST"
                                            action="{{ route('admin.pengguna.destroy', $user->id_pengguna) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus permanen akun {{ $user->nama }}? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-red-100 text-red-700 hover:bg-red-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-right">
                                        <span class="text-xs text-gray-400 italic">Akun Admin</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection