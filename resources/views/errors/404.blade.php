<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Halaman Tidak Ditemukan - JasaKampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FDF8F5] min-h-screen flex items-center justify-center p-4 text-gray-800">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-[#F5E6DC] text-[#7A1C33] font-bold text-xl flex items-center justify-center mx-auto mb-4">
            404
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
            Halaman atau layanan yang Anda cari tidak tersedia atau sudah dinonaktifkan.
        </p>

        <div class="mt-6">
            <a href="{{ url('/') }}"
               class="inline-block px-6 py-2.5 rounded-xl bg-[#7A1C33] hover:bg-[#5E1426] text-white text-sm font-semibold transition">
                Kembali ke Beranda Saya
            </a>
        </div>
    </div>
</body>
</html>