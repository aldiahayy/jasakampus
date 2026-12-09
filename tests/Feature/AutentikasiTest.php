<?php

namespace Tests\Feature;

use App\Mail\OtpRegistrasiMail;
use App\Mail\ResetPasswordMail;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_palsu_atau_domain_tidak_aktif_ditolak_saat_registrasi(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@domainngarang123456.test',
            'password' => 'password123',
            'peran' => 'pemesan',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('pengguna', 0);
    }

    public function test_pengguna_dapat_mendaftar_dengan_verifikasi_otp_email(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'nama' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => 'password123',
            'peran' => 'penyedia',
        ]);

        $response->assertRedirect(route('register.verifikasi'));
        Mail::assertSent(OtpRegistrasiMail::class);

        $otp = session('registrasi_tertunda.otp');

        $verifikasiResponse = $this->post('/register/verifikasi', [
            'otp' => $otp,
        ]);

        $verifikasiResponse->assertRedirect(route('login'));
        $this->assertGuest();

        $this->assertDatabaseHas('pengguna', [
            'email' => 'budi.santoso@gmail.com',
            'peran' => 'penyedia',
            'status_akun' => 'aktif',
        ]);

        $pengguna = Pengguna::where('email', 'budi.santoso@gmail.com')->first();

        $this->assertDatabaseHas('profil_penyedia', [
            'id_pengguna' => $pengguna->id_pengguna,
            'status_verifikasi' => false,
        ]);
    }

    public function test_lupa_password_mengirim_tautan_dan_mengubah_password(): void
    {
        Mail::fake();

        $pengguna = Pengguna::create([
            'nama' => 'Sari Amelia',
            'email' => 'sari.amelia@gmail.com',
            'password_hash' => Hash::make('passwordlama123'),
            'peran' => 'pemesan',
            'status_akun' => 'aktif',
        ]);

        $resetUrl = '';

        $this->post(route('password.email'), [
            'email' => 'sari.amelia@gmail.com',
        ])->assertSessionHas('success');

        Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use (&$resetUrl) {
            $resetUrl = $mail->resetUrl;
            return true;
        });

        // Tolak jika password baru sama dengan password lama
        $this->post($resetUrl, [
            'password' => 'passwordlama123',
            'password_confirmation' => 'passwordlama123',
        ])->assertSessionHasErrors('password');

        // Berhasil jika menggunakan password yang berbeda
        $this->post($resetUrl, [
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('passwordbaru123', $pengguna->fresh()->password_hash));
    }

    public function test_pendaftaran_sebagai_admin_dari_publik_ditolak(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Penyusup',
            'email' => 'hacker@gmail.com',
            'password' => 'password123',
            'peran' => 'admin',
        ]);

        $response->assertSessionHasErrors('peran');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_ditolak_saat_login(): void
    {
        Pengguna::create([
            'nama' => 'User Nonaktif',
            'email' => 'nonaktif@gmail.com',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemesan',
            'status_akun' => 'nonaktif',
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif@gmail.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pemesan_tidak_dapat_mengakses_halaman_admin(): void
    {
        $pemesan = Pengguna::create([
            'nama' => 'Sari',
            'email' => 'sari@gmail.com',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemesan',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($pemesan)->get('/admin/dashboard');

        $response->assertStatus(403);
    }
    public function test_admin_dapat_menghapus_akun_pemesan_atau_penyedia(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Utama',
            'email' => 'admin@gmail.com',
            'password_hash' => Hash::make('password123'),
            'peran' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $pemesan = Pengguna::create([
            'nama' => 'Akun Dihapus',
            'email' => 'hapus@gmail.com',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemesan',
            'status_akun' => 'aktif',
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $pemesan->id_pengguna));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('pengguna', [
            'id_pengguna' => $pemesan->id_pengguna,
        ]);
    }
}