<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PenggunaController as AdminPenggunaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LupaPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Pemesan\BerandaController as PemesanBerandaController;
use App\Http\Controllers\Pemesan\JasaController as PemesanJasaController;
use App\Http\Controllers\Pemesan\PesananController as PemesanPesananController;
use App\Http\Controllers\Pemesan\UlasanController as PemesanUlasanController;
use App\Http\Controllers\Penyedia\DashboardController as PenyediaDashboardController;
use App\Http\Controllers\Penyedia\JasaController as PenyediaJasaController;
use App\Http\Controllers\Penyedia\PesananController as PenyediaPesananController;
use App\Http\Controllers\Penyedia\ProfilController as PenyediaProfilController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->peran) {
        'admin' => redirect()->route('admin.dashboard'),
        'penyedia' => redirect()->route('penyedia.dashboard'),
        default => redirect()->route('pemesan.beranda'),
    };
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/register/verifikasi', [RegisteredUserController::class, 'formVerifikasi'])->name('register.verifikasi');
    Route::post('/register/verifikasi', [RegisteredUserController::class, 'prosesVerifikasi']);
    Route::post('/register/kirim-ulang', [RegisteredUserController::class, 'kirimUlangOtp'])->name('register.kirimUlang');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/lupa-password', [LupaPasswordController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [LupaPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password', [LupaPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [LupaPasswordController::class, 'updatePassword'])->name('password.update');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Rute Laporan Masalah (Pemesan & Penyedia)
Route::middleware(['auth', 'peran:pemesan,penyedia'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');
});

// Rute Pemesan Jasa
Route::middleware(['auth', 'peran:pemesan'])->group(function () {
    Route::get('/beranda', [PemesanBerandaController::class, 'index'])->name('pemesan.beranda');
    Route::get('/jasa', [PemesanJasaController::class, 'index'])->name('pemesan.jasa.index');
    Route::get('/jasa/{jasa}', [PemesanJasaController::class, 'show'])->name('pemesan.jasa.show');

    Route::post('/jasa/{jasa}/pesan', [PemesanPesananController::class, 'store'])->name('pemesan.pesanan.store');
    Route::get('/pesanan-saya/{pesanan}/sukses', [PemesanPesananController::class, 'sukses'])->name('pemesan.pesanan.sukses');
    Route::get('/pesanan-saya', [PemesanPesananController::class, 'index'])->name('pemesan.pesanan.index');
    Route::post('/pesanan/{pesanan}/ulasan', [PemesanUlasanController::class, 'store'])->name('pemesan.ulasan.store');
});

// Rute Penyedia Jasa
Route::middleware(['auth', 'peran:penyedia'])->prefix('penyedia')->name('penyedia.')->group(function () {
    Route::get('/dashboard', [PenyediaDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [PenyediaPesananController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{pesanan}/terima', [PenyediaPesananController::class, 'terima'])->name('pesanan.terima');
    Route::patch('/pesanan/{pesanan}/tolak', [PenyediaPesananController::class, 'tolak'])->name('pesanan.tolak');
    Route::patch('/pesanan/{pesanan}/selesaikan', [PenyediaPesananController::class, 'selesaikan'])->name('pesanan.selesaikan');

    Route::get('/jasa', [PenyediaJasaController::class, 'index'])->name('jasa.index');
    Route::get('/jasa/tambah', [PenyediaJasaController::class, 'create'])->name('jasa.create');
    Route::post('/jasa', [PenyediaJasaController::class, 'store'])->name('jasa.store');
    Route::get('/jasa/{jasa}/edit', [PenyediaJasaController::class, 'edit'])->name('jasa.edit');
    Route::put('/jasa/{jasa}', [PenyediaJasaController::class, 'update'])->name('jasa.update');
    Route::delete('/jasa/{jasa}', [PenyediaJasaController::class, 'destroy'])->name('jasa.destroy');

    Route::get('/profil', [PenyediaProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil/bio', [PenyediaProfilController::class, 'updateBio'])->name('profil.updateBio');
    Route::post('/profil/portfolio', [PenyediaProfilController::class, 'storePortfolio'])->name('portfolio.store');
    Route::delete('/profil/portfolio/{portfolio}', [PenyediaProfilController::class, 'destroyPortfolio'])->name('portfolio.destroy');
});

// Rute Admin
// Rute Admin
Route::middleware(['auth', 'peran:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengguna', [AdminPenggunaController::class, 'index'])->name('pengguna.index');
    Route::patch('/pengguna/{pengguna}/toggle-status', [AdminPenggunaController::class, 'toggleStatus'])->name('pengguna.toggleStatus');
    Route::patch('/pengguna/{pengguna}/verifikasi', [AdminPenggunaController::class, 'verifikasiPenyedia'])->name('pengguna.verifikasi');
    Route::delete('/pengguna/{pengguna}', [AdminPenggunaController::class, 'destroy'])->name('pengguna.destroy');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::patch('/laporan/{laporan}/tangani', [AdminLaporanController::class, 'tangani'])->name('laporan.tangani');

    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
});
