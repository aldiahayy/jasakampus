<?php
namespace Tests\Feature;
use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\ProfilPenyedia;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransaksiDanModerasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatAktorDanJasa(): array
    {
        $kategori = Kategori::create(['nama_kategori' => 'Desain Grafis']);

        $admin = Pengguna::create([
            'nama' => 'Admin Kampus',
            'email' => 'admin@kampus.ac.id',
            'password_hash' => Hash::make('password123'),
            'peran' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $penyedia = Pengguna::create([
            'nama' => 'Ihwall',
            'email' => 'penyedia@kampus.ac.id',
            'password_hash' => Hash::make('password123'),
            'peran' => 'penyedia',
            'status_akun' => 'aktif',
        ]);

        ProfilPenyedia::create([
            'id_pengguna' => $penyedia->id_pengguna,
            'bio' => 'Desainer grafis mahasiswa.',
            'status_verifikasi' => false,
        ]);

        $pemesan = Pengguna::create([
            'nama' => 'Sari Amelia',
            'email' => 'pemesan@kampus.ac.id',
            'password_hash' => Hash::make('password123'),
            'peran' => 'pemesan',
            'status_akun' => 'aktif',
        ]);

        $jasa = Jasa::create([
            'id_penyedia' => $penyedia->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'judul' => 'Desain Logo Organisasi',
            'deskripsi' => 'Logo vektor lengkap.',
            'harga' => 150000,
            'status_jasa' => 'aktif',
        ]);

        return compact('admin', 'penyedia', 'pemesan', 'jasa');
    }

    public function test_state_pattern_menolak_lompatan_status_pesanan(): void
    {
        ['pemesan' => $pemesan, 'jasa' => $jasa] = $this->buatAktorDanJasa();

        $pesanan = Pesanan::create([
            'id_pemesan' => $pemesan->id_pengguna,
            'id_jasa' => $jasa->id_jasa,
            'catatan' => 'Butuh cepat',
            'harga_pesanan' => 150000,
            'status' => 'menunggu',
        ]);

        $this->expectException(DomainException::class);
        $pesanan->state()->selesaikan($pesanan);
    }

    public function test_siklus_penuh_pemesanan_hingga_ulasan(): void
    {
        ['penyedia' => $penyedia, 'pemesan' => $pemesan, 'jasa' => $jasa] = $this->buatAktorDanJasa();

        $response = $this->actingAs($pemesan)
            ->post(route('pemesan.pesanan.store', $jasa->id_jasa), [
                'catatan' => 'Desain logo himpunan warna maroon.',
            ]);

        $pesanan = Pesanan::firstOrFail();
        $response->assertRedirect(route('pemesan.pesanan.sukses', $pesanan->id_pesanan));
        $this->assertSame('menunggu', $pesanan->status);

        $this->actingAs($penyedia)
            ->patch(route('penyedia.pesanan.terima', $pesanan->id_pesanan));
        $this->assertSame('diproses', $pesanan->fresh()->status);

        $this->actingAs($penyedia)
            ->patch(route('penyedia.pesanan.selesaikan', $pesanan->id_pesanan));
        $this->assertSame('selesai', $pesanan->fresh()->status);

        $this->actingAs($pemesan)
            ->post(route('pemesan.ulasan.store', $pesanan->id_pesanan), [
                'rating' => 5,
                'komentar' => 'Hasil sangat memuaskan dan tepat waktu.',
            ])
            ->assertRedirect(route('pemesan.pesanan.index'));

        $this->assertDatabaseHas('ulasan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'rating' => 5,
        ]);
    }

    public function test_pelaporan_masalah_dan_moderasi_admin(): void
    {
        ['admin' => $admin, 'penyedia' => $penyedia, 'pemesan' => $pemesan] = $this->buatAktorDanJasa();

        $this->actingAs($pemesan)
            ->post(route('laporan.store'), [
                'deskripsi' => 'Penyedia belum merespons pesan konfirmasi selama 2 hari.',
            ])
            ->assertRedirect(route('laporan.index'));

        $laporan = Laporan::firstOrFail();
        $this->assertSame('baru', $laporan->status_laporan);

        $this->actingAs($admin)
            ->patch(route('admin.laporan.tangani', $laporan->id_laporan));

        $this->assertDatabaseHas('laporan', [
            'id_laporan' => $laporan->id_laporan,
            'status_laporan' => 'ditangani',
            'id_penangan' => $admin->id_pengguna,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pengguna.verifikasi', $penyedia->id_pengguna));

        $this->assertDatabaseHas('profil_penyedia', [
            'id_pengguna' => $penyedia->id_pengguna,
            'status_verifikasi' => true,
        ]);
    }
}