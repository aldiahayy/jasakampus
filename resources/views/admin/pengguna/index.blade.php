@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Verifikasi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pengguna & Verifikasi Penyedia</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola status aktif akun dan verifikasi identitas penyedia jasa.</p>
        </div>

        <div class="flex gap-2 text-xs font-semibold">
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
                            <td class="py-4 px-5">
                                <p class="font-bold text-gray-900">{{ $user->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>

                            <td class="py-4 px-5">
                                <span
                                    class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F5E6DC] text-[#7A1C33] capitalize">
                                    {{ $user->peran }}
                                </span>
                            </td>

                            <td class="py-4 px-5">
                                @if ($user->peran === 'penyedia' && $user->profilPenyedia)
                                    @if ($user->profilPenyedia->status_verifikasi)
                                        <span
                                            class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Terverifikasi</span>
                                    @else
                                        <span
                                            class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">Belum
                                            Verifikasi</span>
                                    @endif
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>

                            <td class="py-4 px-5">
                                <span
                                    class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $user->status_akun === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }} capitalize">
                                    {{ $user->status_akun }}
                                </span>
                            </td>

                            <td class="py-4 px-5">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($user->peran === 'penyedia' && $user->profilPenyedia)
                                        <form method="POST"
                                            action="{{ route('admin.pengguna.verifikasi', $user->id_pengguna) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3 py-1.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                {{ $user->profilPenyedia->status_verifikasi ? 'Batal Verifikasi' : 'Verifikasi' }}
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST"
                                        action="{{ route('admin.pengguna.toggleStatus', $user->id_pengguna) }}"
                                        onsubmit="return confirm('Ubah status aktif akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ $user->status_akun === 'aktif' ? 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-100' : 'bg-green-600 text-white hover:bg-green-700' }}">
                                            {{ $user->status_akun === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
