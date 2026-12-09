<?php

namespace Database\Seeders;

use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\ProfilPenyedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Kategori Awal (aman dijalankan berulang kali)
        $daftarKategori = [
            'Desain Grafis',
            'Pemrograman & Web',
            'Bimbingan Belajar',
            'Fotografi & Videografi',
            'Penulisan & Terjemahan',
        ];

        $kategoriTersimpan = [];
        foreach ($daftarKategori as $nama) {
            $kategoriTersimpan[$nama] = Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }

        // 2. Akun Admin
        Pengguna::FirstOrCreate(
            ['email' => 'admin@jasakampus.test'],
            [
                'nama' => 'Admin JasaKampus',
                'password_hash' => Hash::make('password123'),
                'peran' => 'admin',
                'status_akun' => 'nonaktif',
            ],
            ['email' => 'aldisalam103@gmail.com'],
            [
                'nama' => 'Admin JasaKampus',
                'password_hash' => Hash::make('password123'),
                'peran' => 'admin',
                'status_akun' => 'aktif',
            ]
        );

        // 3. Akun Penyedia Jasa + ProfilPenyedia
        $penyedia = Pengguna::firstOrCreate(
            ['email' => 'penyedia@jasakampus.test'],
            [
                'nama' => 'Ihwall',
                'password_hash' => Hash::make('password123'),
                'peran' => 'penyedia',
                'status_akun' => 'aktif',
            ]
        );

        ProfilPenyedia::firstOrCreate(
            ['id_pengguna' => $penyedia->id_pengguna],
            [
                'bio' => 'Mahasiswa Teknik Informatika yang berpengalaman di bidang desain grafis dan pengembangan web.',
                'status_verifikasi' => true,
            ]
        );

        // 4. Akun Pemesan Jasa
        Pengguna::firstOrCreate(
            ['email' => 'pemesan@jasakampus.test'],
            [
                'nama' => 'Sari Amelia',
                'password_hash' => Hash::make('password123'),
                'peran' => 'pemesan',
                'status_akun' => 'aktif',
            ]
        );

        // 5. Contoh Layanan Jasa Awal
        Jasa::firstOrCreate(
            [
                'id_penyedia' => $penyedia->id_pengguna,
                'judul' => 'Desain Logo & Branding',
            ],
            [
                'id_kategori' => $kategoriTersimpan['Desain Grafis']->id_kategori,
                'deskripsi' => 'Pembuatan logo profesional untuk organisasi kampus, UMKM, dan acara mahasiswa lengkap dengan file vektor.',
                'harga' => 150000,
                'status_jasa' => 'aktif',
            ]
        );
    }
}