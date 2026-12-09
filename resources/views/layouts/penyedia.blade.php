<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Penyedia Jasa') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen text-gray-800 overflow-x-hidden">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('penyedia.dashboard') }}" class="font-bold text-lg text-[#7A1C33]">
                    JasaKampus <span class="text-xs font-medium text-gray-400">Penyedia</span>
                </a>

                <div class="hidden md:flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('penyedia.dashboard') }}"
                       class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('penyedia.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('penyedia.jasa.index') }}"
                       class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('penyedia.jasa.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Jasa Saya
                    </a>
                    @if (Route::has('penyedia.pesanan.index'))
                        <a href="{{ route('penyedia.pesanan.index') }}"
                           class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('penyedia.pesanan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                            Pesanan Masuk
                        </a>
                    @endif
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

                <button type="button" onclick="document.getElementById('mobileMenuPenyedia').classList.toggle('hidden')"
                        aria-label="Buka Menu"
                        class="md:hidden p-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <div id="mobileMenuPenyedia" class="hidden md:hidden mt-3 pt-3 border-t border-gray-100 flex flex-col gap-1.5 text-sm font-medium">
                <a href="{{ route('penyedia.dashboard') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('penyedia.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Dashboard</a>
                <a href="{{ route('penyedia.jasa.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('penyedia.jasa.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Jasa Saya</a>
                @if (Route::has('penyedia.pesanan.index'))
                    <a href="{{ route('penyedia.pesanan.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('penyedia.pesanan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Pesanan Masuk</a>
                @endif
                <a href="{{ route('laporan.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Laporan</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-red-600">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-7">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>