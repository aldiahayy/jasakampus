<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <p class="text-xs font-bold tracking-widest text-[#7A1C33] uppercase">JASAKAMPUS</p>
        <h1 class="text-2xl font-bold text-gray-900 mt-1">Verifikasi Email</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6 leading-relaxed">
            Masukkan 6 digit kode verifikasi yang telah kami kirimkan ke <span class="font-semibold text-gray-800">{{ $email }}</span>.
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

        <form method="POST" action="{{ route('register.verifikasi') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kode OTP (6 Digit)</label>
                <input type="text" name="otp" maxlength="6" inputmode="numeric" placeholder="000000" autofocus
                       class="w-full px-4 py-3 rounded-xl border {{ $errors->has('otp') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} text-center text-xl font-bold tracking-[0.4em] focus:outline-none focus:border-[#7A1C33]">
                @error('otp')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white font-semibold transition">
                Verifikasi & Buat Akun
            </button>
        </form>

        <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
            Tidak menerima kode? Periksa folder <strong>Spam</strong> atau pastikan alamat email tersebut benar-benar sudah dibuat dan aktif.
        </div>

        <div class="mt-5 flex items-center justify-between text-xs text-gray-500">
            <a href="{{ route('register') }}" class="font-semibold text-gray-700 hover:underline">&lsaquo; Ubah alamat email</a>

            <form method="POST" action="{{ route('register.kirimUlang') }}">
                @csrf
                <button type="submit" class="font-semibold text-[#7A1C33] hover:underline">
                    Kirim Ulang Kode
                </button>
            </form>
        </div>
    </div>
</body>
</html>