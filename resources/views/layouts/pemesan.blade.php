<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JasaKampus') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/jk-motion.css') }}?v=1">
</head>

<body class="min-h-screen text-gray-800 overflow-x-hidden">
    {{-- Stage background ambient (dot-grid, noise, glow kursor, orbs, cincin) --}}
    <div class="jk-bg-stage" aria-hidden="true">
        <div class="jk-bg-dots"></div>
        <div class="jk-bg-noise"></div>
        <div class="jk-cursor-glow" id="jkCursorGlow"></div>
        <div class="jk-orb jk-orb-1"></div>
        <div class="jk-orb jk-orb-2"></div>
        <div class="jk-orb jk-orb-3"></div>
        <div class="jk-ring jk-ring-left"></div>
        <div class="jk-ring jk-ring-right"></div>
    </div>

    <nav class="jk-nav-glass bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
            <!-- Baris Atas: Logo + Pencarian (Desktop) + Tombol Hamburger (Mobile) -->
            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('pemesan.beranda') }}" class="jk-brand-link font-bold text-lg text-[#7A1C33] shrink-0">
                    JasaKampus
                </a>

                <!-- Pencarian versi Tablet/Desktop -->
                <form method="GET" action="{{ route('pemesan.jasa.index') }}" class="hidden md:flex flex-1 max-w-lg items-center">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jasa di kampusmu..."
                        class="w-full px-3.5 py-2 rounded-l-xl border border-gray-200 bg-[#FDF8F5]/60 text-sm focus:outline-none focus:border-[#7A1C33]">
                    <button type="submit" aria-label="Cari"
                        class="jk-btn-shimmer px-4 py-2 rounded-r-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden md:flex items-center gap-2 text-sm font-medium shrink-0">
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
                        <button type="submit" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">
                            Keluar
                        </button>
                    </form>
                </div>

                <!-- Tombol Hamburger Mobile -->
                <button type="button" onclick="document.getElementById('mobileMenuPemesan').classList.toggle('hidden')"
                    aria-label="Buka Menu"
                    class="md:hidden p-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Pencarian versi Mobile (Baris Kedua) -->
            <form method="GET" action="{{ route('pemesan.jasa.index') }}" class="mt-2.5 flex md:hidden items-center">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jasa di kampusmu..."
                    class="w-full px-3.5 py-2 rounded-l-xl border border-gray-200 bg-[#FDF8F5]/60 text-xs focus:outline-none focus:border-[#7A1C33]">
                <button type="submit" aria-label="Cari"
                    class="jk-btn-shimmer px-3.5 py-2 rounded-r-xl bg-[#7A1C33] text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>

            <!-- Dropdown Menu Mobile -->
            <div id="mobileMenuPemesan" class="hidden md:hidden mt-3 pt-3 border-t border-gray-100 flex flex-col gap-1.5 text-sm font-medium">
                <a href="{{ route('pemesan.beranda') }}"
                    class="px-3 py-2 rounded-xl {{ request()->routeIs('pemesan.beranda') || request()->routeIs('pemesan.jasa.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    Beranda
                </a>
                <a href="{{ route('pemesan.pesanan.index') }}"
                    class="px-3 py-2 rounded-xl {{ request()->routeIs('pemesan.pesanan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    Pesanan
                </a>
                <a href="{{ route('laporan.index') }}"
                    class="px-3 py-2 rounded-xl {{ request()->routeIs('laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    Laporan
                </a>
                <form method="POST" action="{{ route('logout') }}" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-red-600 hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-7">
        @if (session('success'))
        <div class="jk-alert-anim mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-800">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="jk-alert-anim mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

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

        const revealEls = document.querySelectorAll('.jk-reveal, .jk-reveal-left, .jk-reveal-right, .jk-reveal-scale');
        if (revealEls.length) {
            if ('IntersectionObserver' in window) {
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
            } else {
                revealEls.forEach((el) => el.classList.add('is-visible'));
            }
        }
    </script>
</body>

</html>