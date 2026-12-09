<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen text-gray-800">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-[#7A1C33]">
                    JasaKampus <span class="text-xs font-semibold px-2 py-0.5 rounded-md bg-[#F5E6DC] text-[#7A1C33] ml-1">Admin</span>
                </a>

                <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium overflow-x-auto">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.pengguna.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Pengguna & Verifikasi
                    </a>
                    <a href="{{ route('admin.laporan.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Laporan Masalah
                    </a>
                    <a href="{{ route('admin.kategori.index') }}"
                       class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Kategori
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>