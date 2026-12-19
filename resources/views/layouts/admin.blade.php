<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- 1. TARUH LINK CSS DI SINI (sebelum </head>) --}}
    <link rel="stylesheet" href="{{ asset('css/jk-motion.css') }}?v=1">
</head>

<body class="min-h-screen text-gray-800 overflow-x-hidden">

    {{-- 2. TARUH STAGE BACKGROUND DI SINI (tepat setelah <body>) --}}
    <div class="jk-bg-stage" aria-hidden="true">
        <div class="jk-bg-dots"></div>
        <div class="jk-cursor-glow" id="jkCursorGlow"></div>
        <div class="jk-orb jk-orb-1"></div>
        <div class="jk-orb jk-orb-2"></div>
        <div class="jk-orb jk-orb-3"></div>
        <div class="jk-ring jk-ring-left"></div>
        <div class="jk-ring jk-ring-right"></div>
    </div>

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-[#7A1C33]">
                    JasaKampus <span class="text-xs font-medium text-gray-400">Admin</span>
                </a>

                <div class="hidden md:flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">Dashboard</a>
                    @if (Route::has('admin.pengguna.index'))
                    <a href="{{ route('admin.pengguna.index') }}" class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">Pengguna</a>
                    @endif
                    @if (Route::has('admin.kategori.index'))
                    <a href="{{ route('admin.kategori.index') }}" class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">Kategori</a>
                    @endif
                    @if (Route::has('admin.laporan.index'))
                    <a href="{{ route('admin.laporan.index') }}" class="px-3 py-1.5 rounded-xl transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">Laporan</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50">Keluar</button>
                    </form>
                </div>

                <button type="button" onclick="document.getElementById('mobileMenuAdmin').classList.toggle('hidden')"
                    aria-label="Buka Menu"
                    class="md:hidden p-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobileMenuAdmin" class="hidden md:hidden mt-3 pt-3 border-t border-gray-100 flex flex-col gap-1.5 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Dashboard</a>
                @if (Route::has('admin.pengguna.index'))
                <a href="{{ route('admin.pengguna.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('admin.pengguna.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Pengguna</a>
                @endif
                @if (Route::has('admin.kategori.index'))
                <a href="{{ route('admin.kategori.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('admin.kategori.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Kategori</a>
                @endif
                @if (Route::has('admin.laporan.index'))
                <a href="{{ route('admin.laporan.index') }}" class="px-3 py-2 rounded-xl {{ request()->routeIs('admin.laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700' }}">Laporan</a>
                @endif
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

    {{-- 3. TARUH SCRIPT GERAK DI SINI (sebelum </body>) --}}
    <script>
        const glow = document.getElementById('jkCursorGlow');
        if (glow && window.matchMedia('(pointer: fine)').matches) {
            document.addEventListener('pointermove', (e) => {
                glow.style.setProperty('--mx', (e.clientX / window.innerWidth) * 100 + '%');
                glow.style.setProperty('--my', (e.clientY / window.innerHeight) * 100 + '%');
            }, {
                passive: true
            });
        }

        const revealEls = document.querySelectorAll('.jk-reveal');
        if (revealEls.length) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach((entry, idx) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => entry.target.classList.add('is-visible'), idx * 70);
                        io.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            revealEls.forEach((el) => io.observe(el));
        }
    </script>
</body>

</html>