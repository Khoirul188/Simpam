<?php

namespace Tests\Feature;

use App\Models\JadwalPerawatan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Mesin;
use App\Models\RiwayatPerbaikan;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimpamTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Pembantu ----------

    private function admin(): User
    {
        return User::create(['name' => 'Admin Uji', 'email' => 'admin@uji.test', 'password' => 'rahasia123', 'role' => 'admin']);
    }

    /** Akun teknisi lengkap dengan profil teknisinya. */
    private function teknisi(string $email = 'teknisi@uji.test', string $nip = 'TK001'): array
    {
        $user = User::create(['name' => 'Teknisi Uji', 'email' => $email, 'password' => 'rahasia123', 'role' => 'teknisi']);
        $profil = Teknisi::create(['user_id' => $user->id, 'nip' => $nip, 'nama_teknisi' => 'Teknisi ' . $nip]);

        return [$user, $profil];
    }

    private function mesin(string $kode = 'M001', string $kondisi = 'baik'): Mesin
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Kategori Uji']);

        return Mesin::create([
            'kategori_id' => $kategori->id, 'kode_mesin' => $kode, 'nama_mesin' => 'Mesin ' . $kode, 'kondisi' => $kondisi,
        ]);
    }

    private function jadwal(Mesin $mesin, Teknisi $teknisi, User $pembuat, string $status = 'dijadwalkan'): JadwalPerawatan
    {
        return JadwalPerawatan::create([
            'mesin_id' => $mesin->id, 'teknisi_id' => $teknisi->id, 'user_id' => $pembuat->id,
            'tanggal_perawatan' => '2026-12-01', 'jenis_perawatan' => 'Pelumasan', 'status' => $status,
        ]);
    }

    private function laporan(Mesin $mesin, User $pelapor, ?Teknisi $teknisi = null, string $status = 'diproses'): LaporanKerusakan
    {
        return LaporanKerusakan::create([
            'mesin_id' => $mesin->id, 'pelapor_id' => $pelapor->id, 'teknisi_id' => $teknisi?->id,
            'tanggal_kerusakan' => '2026-11-20', 'tingkat_kerusakan' => 'sedang',
            'deskripsi_kerusakan' => 'Mesin berhenti', 'status' => $status,
        ]);
    }

    private function dataRiwayat(LaporanKerusakan $laporan, string $hasil): array
    {
        return [
            'laporan_kerusakan_id' => $laporan->id, 'tanggal_perbaikan' => '2026-11-22',
            'tindakan_perbaikan' => 'Ganti komponen', 'hasil_perbaikan' => $hasil, 'biaya_perbaikan' => 100000,
        ];
    }

    // ---------- Autentikasi dan hak akses ----------

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_gagal_dan_berhasil(): void
    {
        $admin = $this->admin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $admin->email, 'password' => 'rahasia123'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_teknisi_tidak_boleh_membuka_halaman_khusus_admin(): void
    {
        [$user] = $this->teknisi();

        $this->actingAs($user)->get(route('pengguna.index'))->assertForbidden();
        $this->actingAs($user)->get(route('mesin.create'))->assertForbidden();
        $this->actingAs($user)->get(route('mesin.index'))->assertOk();
    }

    public function test_semua_halaman_daftar_bisa_dibuka_admin(): void
    {
        $admin = $this->admin();
        [$user, $profil] = $this->teknisi();
        $mesin = $this->mesin();
        $this->jadwal($mesin, $profil, $admin);
        $laporan = $this->laporan($mesin, $admin, $profil);
        RiwayatPerbaikan::create($this->dataRiwayat($laporan, 'berhasil'));

        foreach (['dashboard', 'kategori.index', 'mesin.index', 'teknisi.index', 'jadwal-perawatan.index',
            'laporan-kerusakan.index', 'riwayat-perbaikan.index', 'pengguna.index'] as $nama) {
            $this->actingAs($admin)->get(route($nama))->assertOk();
        }
    }

    // ---------- Kode dan NIP otomatis ----------

    public function test_kode_mesin_dibuat_otomatis_berurutan(): void
    {
        $admin = $this->admin();
        $kategori = Kategori::create(['nama_kategori' => 'Kategori Uji']);
        $data = ['kategori_id' => $kategori->id, 'nama_mesin' => 'Mesin Baru', 'kondisi' => 'baik'];

        $this->actingAs($admin)->post(route('mesin.store'), $data)->assertRedirect(route('mesin.index'));
        $this->actingAs($admin)->post(route('mesin.store'), $data);

        $this->assertSame(['M001', 'M002'], Mesin::orderBy('id')->pluck('kode_mesin')->all());
    }

    public function test_nip_teknisi_dibuat_otomatis(): void
    {
        $this->actingAs($this->admin())
            ->post(route('teknisi.store'), ['nama_teknisi' => 'Teknisi Baru'])
            ->assertRedirect(route('teknisi.index'));

        $this->assertDatabaseHas('teknisis', ['nama_teknisi' => 'Teknisi Baru', 'nip' => 'TK001']);
    }

    // ---------- Aturan bisnis ----------

    public function test_laporan_baru_mengubah_mesin_menjadi_rusak(): void
    {
        $admin = $this->admin();
        $mesin = $this->mesin();

        $this->actingAs($admin)->post(route('laporan-kerusakan.store'), [
            'mesin_id' => $mesin->id, 'tanggal_kerusakan' => '2026-11-20',
            'tingkat_kerusakan' => 'berat', 'deskripsi_kerusakan' => 'Bocor',
        ])->assertRedirect(route('laporan-kerusakan.index'));

        $this->assertSame('rusak', $mesin->fresh()->kondisi);
        $this->assertDatabaseHas('laporan_kerusakans', ['mesin_id' => $mesin->id, 'status' => 'dilaporkan', 'pelapor_id' => $admin->id]);
    }

    public function test_laporan_dengan_teknisi_langsung_berstatus_diproses(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin();

        $this->actingAs($admin)->post(route('laporan-kerusakan.store'), [
            'mesin_id' => $mesin->id, 'teknisi_id' => $profil->id, 'tanggal_kerusakan' => '2026-11-20',
            'tingkat_kerusakan' => 'ringan', 'deskripsi_kerusakan' => 'Bunyi aneh',
        ]);

        $this->assertDatabaseHas('laporan_kerusakans', ['mesin_id' => $mesin->id, 'status' => 'diproses']);
    }

    public function test_perbaikan_berhasil_menyelesaikan_laporan_dan_memulihkan_mesin(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin('M001', 'rusak');
        $laporan = $this->laporan($mesin, $admin, $profil);

        $this->actingAs($admin)->post(route('riwayat-perbaikan.store'), $this->dataRiwayat($laporan, 'berhasil'))
            ->assertRedirect(route('riwayat-perbaikan.index'));

        $this->assertSame('selesai', $laporan->fresh()->status);
        $this->assertSame('baik', $mesin->fresh()->kondisi);
    }

    public function test_perbaikan_belum_berhasil_membuat_mesin_tetap_rusak(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin('M001', 'rusak');
        $laporan = $this->laporan($mesin, $admin, $profil);

        $this->actingAs($admin)->post(route('riwayat-perbaikan.store'), $this->dataRiwayat($laporan, 'belum_berhasil'));

        $this->assertSame('diproses', $laporan->fresh()->status);
        $this->assertSame('rusak', $mesin->fresh()->kondisi);
    }

    public function test_menghapus_catatan_perbaikan_membuka_kembali_laporan(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin('M001', 'baik');
        $laporan = $this->laporan($mesin, $admin, $profil, 'selesai');
        $riwayat = RiwayatPerbaikan::create($this->dataRiwayat($laporan, 'berhasil'));

        $this->actingAs($admin)->delete(route('riwayat-perbaikan.destroy', $riwayat));

        $this->assertDatabaseMissing('riwayat_perbaikans', ['id' => $riwayat->id]);
        $this->assertSame('diproses', $laporan->fresh()->status);
        $this->assertSame('rusak', $mesin->fresh()->kondisi);
    }

    public function test_teknisi_hanya_boleh_mencatat_perbaikan_laporannya_sendiri(): void
    {
        $admin = $this->admin();
        [, $milikA] = $this->teknisi('a@uji.test', 'TK001');
        [$userB] = $this->teknisi('b@uji.test', 'TK002');
        $laporan = $this->laporan($this->mesin('M001', 'rusak'), $admin, $milikA);

        $this->actingAs($userB)->post(route('riwayat-perbaikan.store'), $this->dataRiwayat($laporan, 'berhasil'))
            ->assertForbidden();

        $this->assertDatabaseCount('riwayat_perbaikans', 0);
    }

    // ---------- Jadwal perawatan ----------

    public function test_alur_status_jadwal_oleh_teknisi_pemilik(): void
    {
        $admin = $this->admin();
        [$user, $profil] = $this->teknisi();
        $mesin = $this->mesin();
        $jadwal = $this->jadwal($mesin, $profil, $admin);

        $this->actingAs($user)->patch(route('jadwal-perawatan.status', $jadwal), ['status' => 'proses']);
        $this->assertSame('proses', $jadwal->fresh()->status);
        $this->assertSame('perawatan', $mesin->fresh()->kondisi);

        // Selesai wajib menyebut kondisi mesin
        $this->actingAs($user)->patch(route('jadwal-perawatan.status', $jadwal), ['status' => 'selesai'])
            ->assertSessionHasErrors('kondisi_mesin');

        $this->actingAs($user)->patch(route('jadwal-perawatan.status', $jadwal), ['status' => 'selesai', 'kondisi_mesin' => 'baik']);
        $this->assertSame('selesai', $jadwal->fresh()->status);
        $this->assertSame('baik', $mesin->fresh()->kondisi);
    }

    public function test_teknisi_tidak_boleh_mengubah_jadwal_milik_teknisi_lain(): void
    {
        $admin = $this->admin();
        [, $milikA] = $this->teknisi('a@uji.test', 'TK001');
        [$userB] = $this->teknisi('b@uji.test', 'TK002');
        $jadwal = $this->jadwal($this->mesin(), $milikA, $admin);

        $this->actingAs($userB)->patch(route('jadwal-perawatan.status', $jadwal), ['status' => 'proses'])->assertForbidden();
        $this->assertSame('dijadwalkan', $jadwal->fresh()->status);
    }

    private function dataJadwal(Mesin $mesin, Teknisi $teknisi, string $mulai, string $selesai): array
    {
        return [
            'mesin_id' => $mesin->id, 'teknisi_id' => $teknisi->id, 'tanggal_perawatan' => '2026-12-10',
            'waktu_mulai' => $mulai, 'waktu_selesai' => $selesai, 'jenis_perawatan' => 'Pelumasan',
        ];
    }

    public function test_waktu_selesai_harus_setelah_waktu_mulai(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();

        $this->actingAs($admin)->post(route('jadwal-perawatan.store'), $this->dataJadwal($this->mesin(), $profil, '10:00', '09:00'))
            ->assertSessionHasErrors('waktu_selesai');
        $this->assertDatabaseCount('jadwal_perawatans', 0);
    }

    public function test_jadwal_yang_jamnya_bentrok_ditolak(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin();

        $this->actingAs($admin)->post(route('jadwal-perawatan.store'), $this->dataJadwal($mesin, $profil, '09:00', '11:00'));
        $this->actingAs($admin)->post(route('jadwal-perawatan.store'), $this->dataJadwal($mesin, $profil, '10:00', '12:00'))
            ->assertSessionHasErrors('waktu_mulai');

        $this->assertDatabaseCount('jadwal_perawatans', 1);
    }

    public function test_jadwal_yang_jamnya_berurutan_diterima(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin();

        $this->actingAs($admin)->post(route('jadwal-perawatan.store'), $this->dataJadwal($mesin, $profil, '09:00', '11:00'));
        $this->actingAs($admin)->post(route('jadwal-perawatan.store'), $this->dataJadwal($mesin, $profil, '11:00', '12:00'));

        $this->assertDatabaseCount('jadwal_perawatans', 2);
    }
    // ---------- Penghapusan (RESTRICT) ----------

    public function test_mesin_yang_punya_jadwal_tidak_bisa_dihapus(): void
    {
        $admin = $this->admin();
        [, $profil] = $this->teknisi();
        $mesin = $this->mesin();
        $this->jadwal($mesin, $profil, $admin);

        $this->actingAs($admin)->delete(route('mesin.destroy', $mesin))->assertSessionHas('error');
        $this->assertDatabaseHas('mesins', ['id' => $mesin->id]);
    }

    // ---------- Pengguna ----------

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('pengguna.destroy', $admin))->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_tambah_pengguna_dan_ubah_tanpa_mengganti_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('pengguna.store'), [
            'name' => 'Akun Baru', 'email' => 'baru@uji.test', 'role' => 'teknisi',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('pengguna.index'));

        $baru = User::where('email', 'baru@uji.test')->firstOrFail();

        $this->actingAs($admin)->put(route('pengguna.update', $baru), [
            'name' => 'Nama Diubah', 'email' => 'baru@uji.test', 'role' => 'teknisi', 'password' => '',
        ])->assertRedirect(route('pengguna.index'));

        $baru->refresh();
        $this->assertSame('Nama Diubah', $baru->name);
        $this->assertTrue(Hash::check('password123', $baru->password));
    }

    public function test_password_pengguna_baru_minimal_delapan_karakter(): void
    {
        $this->actingAs($this->admin())->post(route('pengguna.store'), [
            'name' => 'Akun', 'email' => 'x@uji.test', 'role' => 'teknisi',
            'password' => 'pendek', 'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');
    }
}