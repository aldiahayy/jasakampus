<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Penyedia Jasa') - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#FDF8F5] min-h-screen text-gray-800">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('penyedia.dashboard') }}" class="font-bold text-lg text-[#7A1C33]">
                    JasaKampus
                </a>

                <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-medium overflow-x-auto">
                    <a href="{{ route('penyedia.dashboard') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('penyedia.dashboard') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('penyedia.pesanan.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('penyedia.pesanan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Pesanan
                    </a>
                    <a href="{{ route('penyedia.jasa.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('penyedia.jasa.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Jasa Saya
                    </a>
                    <a href="{{ route('penyedia.profil.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('penyedia.profil.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Profil
                    </a>
                    <a href="{{ route('laporan.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('laporan.*') ? 'bg-[#F5E6DC] text-[#7A1C33] font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        Laporan
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ auth()->user()->nama }}</p>
                    <p class="text-xs text-gray-500">Penyedia Jasa</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-3.5 py-1.5 rounded-xl border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50">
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
