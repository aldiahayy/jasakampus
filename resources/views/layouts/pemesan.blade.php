<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JasaKampus') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen text-gray-800">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                <a href="{{ route('pemesan.beranda') }}" class="font-bold text-lg text-[#7A1C33] shrink-0">
                    JasaKampus
                </a>

                <form method="GET" action="{{ route('pemesan.beranda') }}" class="flex-1 flex items-center">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jasa di kampusmu..."
                           class="w-full px-3.5 py-2 rounded-l-xl border border-gray-200 bg-[#FDF8F5]/60 text-xs sm:text-sm focus:outline-none focus:border-[#7A1C33]">
                    <button type="submit" aria-label="Cari"
                            class="px-3.5 py-2 rounded-r-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white transition">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium overflow-x-auto shrink-0">
                <a href="{{ route('pemesan.beranda') }}"
                   class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('pemesan.beranda') || request()->routeIs('pemesan.jasa.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    Beranda
                </a>
                <a href="{{ route('pemesan.pesanan.index') }}"
                   class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('pemesan.pesanan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    Pesanan
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    Laporan
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-7">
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