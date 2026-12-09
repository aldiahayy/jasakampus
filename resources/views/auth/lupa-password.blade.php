<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <p class="text-xs font-bold tracking-widest text-[#7A1C33] uppercase">JASAKAMPUS</p>
        <h1 class="text-2xl font-bold text-gray-900 mt-1">Lupa Password</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6 leading-relaxed">
            Masukkan alamat email yang terdaftar. Kami akan mengirimkan tautan untuk mengatur ulang password Anda.
        </p>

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

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Terdaftar</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@gmail.com"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white font-semibold transition">
                Kirim Tautan Reset Password
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Ingat password Anda? <a href="{{ route('login') }}" class="font-semibold text-[#7A1C33] hover:underline">Kembali ke Log In &rsaquo;</a>
        </p>
    </div>
</body>
</html>