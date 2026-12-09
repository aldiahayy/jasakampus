<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <p class="text-xs font-bold tracking-widest text-[#7A1C33] uppercase">JASAKAMPUS</p>
        <h1 class="text-2xl font-bold text-gray-900 mt-1">Atur Ulang Password</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">
            Buat password baru untuk akun <span class="font-semibold text-gray-800">{{ $email }}</span>.
        </p>

        <form method="POST" action="{{ request()->fullUrl() }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="password" placeholder="Minimal 8 karakter"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-red-500 bg-red-50/40' : 'border-gray-200' }} focus:outline-none focus:border-[#7A1C33]">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-[#7A1C33]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white font-semibold transition">
                Simpan Password Baru
            </button>
        </form>
    </div>
</body>
</html>