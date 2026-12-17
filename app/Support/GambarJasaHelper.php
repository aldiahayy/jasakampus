<?php

namespace App\Support;

use App\Models\Jasa;
use Illuminate\Support\Str;

class GambarJasaHelper
{
    public static function folderDariKategori(?string $namaKategori): string
    {
        $nama = Str::lower($namaKategori ?? '');

        return match (true) {
            str_contains($nama, 'desain') => 'desain',
            str_contains($nama, 'pemrograman'),
            str_contains($nama, 'coding'),
            str_contains($nama, 'web'),
            (bool) preg_match('/\bit\b/', $nama) => 'coding',
            str_contains($nama, 'bimbingan'),
            str_contains($nama, 'les'),
            str_contains($nama, 'belajar') => 'les',
            str_contains($nama, 'foto'),
            str_contains($nama, 'video') => 'foto',
            str_contains($nama, 'tulis'),
            str_contains($nama, 'terjemah') => 'tulis',
            default => 'lainnya',
        };
    }

    public static function urlKategori(?string $namaKategori): ?string
    {
        $folder = self::folderDariKategori($namaKategori);
        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];

        foreach (glob(public_path("img/{$folder}.*")) ?: [] as $file) {
            if (! is_file($file)) {
                continue;
            }

            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $ekstensiValid, true)) {
                return asset('img/' . basename($file));
            }
        }

        return null;
    }

    public static function urlJasa(Jasa $jasa): ?string
    {
        // 1. Jika penyedia sudah mengunggah gambar lewat form (tersimpan di storage/)
        if (! empty($jasa->gambar_sampul) && file_exists(public_path('storage/' . $jasa->gambar_sampul))) {
            return asset('storage/' . $jasa->gambar_sampul);
        }

        // 2. Ambil daftar file 1..6 dari folder public/img/{folder}/
        $folder = self::folderDariKategori($jasa->kategori->nama_kategori ?? '');
        $daftarFile = self::daftarGambarFolder($folder);

        if ($daftarFile === []) {
            return null;
        }

        // 3. Petakan gambar secara konsisten berdasarkan urutan jasa di kategorinya
        $idKategori = $jasa->id_kategori ?? $jasa->kategori?->id_kategori;
        $indeks = 0;

        if ($idKategori !== null && $jasa->getKey() !== null) {
            $indeks = Jasa::where('id_kategori', $idKategori)
                ->where($jasa->getKeyName(), '<', $jasa->getKey())
                ->count();
        }

        $fileDipilih = $daftarFile[$indeks % count($daftarFile)];

        return asset("img/{$folder}/" . basename($fileDipilih));
    }

    /**
     * @return array<int, string>
     */
    private static function daftarGambarFolder(string $folder): array
    {
        $dir = public_path("img/{$folder}");
        if (! is_dir($dir)) {
            return [];
        }

        $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
        $files = [];

        foreach (glob($dir . '/*') ?: [] as $file) {
            if (! is_file($file)) {
                continue;
            }

            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, $ekstensiValid, true)) {
                $files[] = $file;
            }
        }

        usort($files, function (string $a, string $b): int {
            return strnatcasecmp(
                pathinfo($a, PATHINFO_FILENAME),
                pathinfo($b, PATHINFO_FILENAME)
            );
        });

        return $files;
    }
}
