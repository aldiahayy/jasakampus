<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/jk-motion.css') }}?v=1">
</head>

<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <div class="w-12 h-12 rounded-xl bg-[#7A1C33] text-white flex items-center justify-center mb-5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>

        <p class="text-xs font-bold tracking-widest text-[#7A1C33] uppercase">JASAKAMPUS</p>
        <h1 class="text-3xl font-bold text-gray-900 mt-1">Log In</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">Masuk ke akun JasaKampus Anda</p>

        @if (session('success'))
        <div class="mb-4 p-3.5 rounded-xl bg-green-50 border border-green-200 text-xs text-green-800">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
            {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email"
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('email')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-sm font-semibold text-gray-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#7A1C33] hover:underline">
                        Lupa password?
                    </a>
                </div>
                <div class="relative">
                    <input type="password" id="login_password" name="password" placeholder="Masukkan password"
                        class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                    <button type="button" onclick="togglePass('login_password')"
                        class="absolute right-3 top-2.5 text-xs font-semibold text-[#7A1C33]">Lihat</button>
                </div>
                @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white font-semibold transition mt-2">
                Log In
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-[#7A1C33] hover:underline">Sign Up &rsaquo;</a>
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