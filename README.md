# JasaKampus — Marketplace Layanan Jasa Mahasiswa

Aplikasi web berbasis **Laravel 13** dan **Tailwind CSS** yang mempertemukan mahasiswa pencari jasa (**Pemesan**) dengan mahasiswa penyedia layanan (**Penyedia Jasa**), dilengkapi panel moderasi **Administrator**.

## Fitur Utama
- **Autentikasi & Otorisasi (RBAC):** Registrasi multi-peran (`pemesan`, `penyedia`), login, pembatasan akses berbasis middleware `CekPeran`, dan status aktif/nonaktif akun.
- **Katalog & Pencarian Jasa:** Manajemen layanan jasa (CRUD & penonaktifan otomatis jika sudah memiliki riwayat pesanan), unggah portofolio, pencarian kata kunci, filter kategori, dan filter rentang harga.
- **Transaksi & State Pattern:** Pengajuan pesanan hingga pemberian rating/ulasan dengan kontrol transisi status (`menunggu` -> `diproses`/`ditolak` -> `selesai`).
- **Moderasi & Laporan Masalah:** Pelaporan kendala oleh pengguna, verifikasi penyedia jasa, pengelolaan kategori, dan penanganan laporan oleh Admin.

## Cara Menjalankan Proyek
1. Pastikan **Laragon / XAMPP** (PHP 8.2+ dan MySQL) sudah berjalan, lalu buat database bernama `jasakampus2`.
2. Salin konfigurasi environment dan sesuaikan nama database di `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
