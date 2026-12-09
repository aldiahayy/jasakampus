<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <div class="w-12 h-12 rounded-xl bg-[#7A1C33] text-white flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>

        <p class="text-xs font-bold tracking-widest text-[#7A1C33] uppercase">JASAKAMPUS</p>
        <h1 class="text-3xl font-bold text-gray-900 mt-1">Sign Up</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">Buat akun baru untuk mulai menggunakan JasaKampus</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('nama') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input type="password" id="reg_password" name="password" placeholder="Minimal 8 karakter"
                           class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                    <button type="button" onclick="togglePass('reg_password')"
                            class="absolute right-3 top-2.5 text-xs font-semibold text-[#7A1C33]">Lihat</button>
                </div>
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar sebagai</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="peran" value="pemesan" class="peer sr-only" {{ old('peran', 'pemesan') === 'pemesan' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-[#7A1C33] peer-checked:bg-[#F5E6DC] text-center transition">
                            <p class="font-bold text-gray-900 text-sm">Pemesan</p>
                            <p class="text-xs text-gray-500 mt-0.5">Mencari jasa</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="peran" value="penyedia" class="peer sr-only" {{ old('peran') === 'penyedia' ? 'checked' : '' }}>
                        <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-[#7A1C33] peer-checked:bg-[#F5E6DC] text-center transition">
                            <p class="font-bold text-gray-900 text-sm">Penyedia</p>
                            <p class="text-xs text-gray-500 mt-0.5">Menawarkan jasa</p>
                        </div>
                    </label>
                </div>
                @error('peran')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white font-semibold transition mt-2">
                Sign Up
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-[#7A1C33] hover:underline">Log In &rsaquo;</a>
        </p>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>