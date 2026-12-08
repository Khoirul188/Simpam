<?php

namespace Database\Seeders;

use App\Models\JadwalPerawatan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Mesin;
use App\Models\RiwayatPerbaikan;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Akun (password otomatis di-hash oleh cast 'hashed' pada model User) ---
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@simpam.test',
            'password' => 'SimpamAdmin123!',
            'role' => 'admin',
        ]);

        $akunTeknisi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'teknisi@simpam.test',
            'password' => 'SimpamTeknisi123!',
            'role' => 'teknisi',
        ]);

        // --- Kategori ---
        $kategori = [];
        foreach (['Mesin Produksi', 'Mesin Pengemasan', 'Mesin Pemotong', 'Mesin Pendingin', 'Mesin Pengolahan'] as $nama) {
            $kategori[$nama] = Kategori::create([
                'nama_kategori' => $nama,
                'deskripsi' => 'Kelompok ' . strtolower($nama) . ' di pabrik',
            ]);
        }

        // --- Mesin: [kode, nama, kategori, lokasi, kondisi] ---
        $dataMesin = [
            ['M001', 'Mesin Produksi Utama', 'Mesin Produksi', 'Area Produksi A', 'baik'],
            ['M002', 'Mesin Pemotong', 'Mesin Pemotong', 'Area Produksi B', 'baik'],
            ['M003', 'Mesin Pengemas', 'Mesin Pengemasan', 'Area Pengemasan', 'perawatan'],
            ['M004', 'Mesin Pendingin', 'Mesin Pendingin', 'Area Pendingin', 'baik'],
            ['M005', 'Mesin Pengolahan', 'Mesin Pengolahan', 'Area Produksi A', 'rusak'],
            ['M006', 'Mesin Produksi Cadangan', 'Mesin Produksi', 'Area Produksi B', 'baik'],
            ['M007', 'Mesin Pemotong Otomatis', 'Mesin Pemotong', 'Area Produksi C', 'baik'],
            ['M008', 'Mesin Pengemas Karton', 'Mesin Pengemasan', 'Area Pengemasan', 'baik'],
            ['M009', 'Mesin Pendingin Gudang', 'Mesin Pendingin', 'Area Gudang', 'rusak'],
            ['M010', 'Mesin Pengolahan Bahan', 'Mesin Pengolahan', 'Area Produksi C', 'baik'],
        ];

        $mesin = [];
        foreach ($dataMesin as $i => [$kode, $nama, $kat, $lokasi, $kondisi]) {
            $mesin[$kode] = Mesin::create([
                'kategori_id' => $kategori[$kat]->id,
                'kode_mesin' => $kode,
                'nama_mesin' => $nama,
                'lokasi' => $lokasi,
                'tanggal_operasional' => now()->subYears(2 + $i)->toDateString(),
                'kondisi' => $kondisi,
            ]);
        }

        // --- Teknisi (hanya yang pertama terhubung ke akun login) ---
        $dataTeknisi = [
            [$akunTeknisi->id, 'TK001', 'Budi Santoso', '081200000001', 'Mekanik'],
            [null, 'TK002', 'Siti Rahayu', '081200000002', 'Kelistrikan'],
            [null, 'TK003', 'Agus Prasetyo', '081200000003', 'Pendingin'],
            [null, 'TK004', 'Dewi Lestari', '081200000004', 'Pengemasan'],
            [null, 'TK005', 'Rudi Hartono', '081200000005', 'Hidrolik'],
        ];

        $teknisi = [];
        foreach ($dataTeknisi as [$userId, $nip, $nama, $hp, $spesialisasi]) {
            $teknisi[] = Teknisi::create([
                'user_id' => $userId,
                'nip' => $nip,
                'nama_teknisi' => $nama,
                'no_hp' => $hp,
                'alamat' => 'Kudus, Jawa Tengah',
                'spesialisasi' => $spesialisasi,
            ]);
        }

        // --- Jadwal perawatan: [kode mesin, indeks teknisi, selisih hari, jenis, status] ---
        $dataJadwal = [
            ['M001', 0, 3, 'Pemeriksaan rutin', 'dijadwalkan'],
            ['M002', 1, 5, 'Pelumasan', 'dijadwalkan'],
            ['M003', 0, 0, 'Penggantian komponen', 'proses'],
            ['M004', 2, 7, 'Pemeriksaan rutin', 'dijadwalkan'],
            ['M006', 3, -10, 'Pembersihan mesin', 'selesai'],
            ['M007', 4, -7, 'Pelumasan', 'selesai'],
            ['M008', 1, 10, 'Pembersihan mesin', 'dijadwalkan'],
            ['M010', 2, -3, 'Pemeriksaan rutin', 'selesai'],
            ['M001', 0, -20, 'Pelumasan', 'selesai'],
            ['M002', 3, -15, 'Pemeriksaan rutin', 'dibatalkan'],
        ];

        foreach ($dataJadwal as $i => [$kode, $t, $hari, $jenis, $status]) {
            $mulai = ['08:00', '10:00', '13:00', '15:00'][$i % 4];
            JadwalPerawatan::create([
                'mesin_id' => $mesin[$kode]->id,
                'teknisi_id' => $teknisi[$t]->id,
                'user_id' => $admin->id,
                'tanggal_perawatan' => now()->addDays($hari)->toDateString(),
                'waktu_mulai' => $mulai . ':00',
                'waktu_selesai' => \Carbon\Carbon::createFromFormat('H:i', $mulai)->addHours(2)->format('H:i:s'),
                'jenis_perawatan' => $jenis,
                'deskripsi' => $jenis . ' mesin ' . $kode,
                'status' => $status,
            ]);
        }

        // --- Laporan kerusakan + riwayat perbaikan ---
        // [kode mesin, pelapor, indeks teknisi, hari lalu, tingkat, status, hasil, biaya]
        $dataLaporan = [
            ['M001', $akunTeknisi, 0, 30, 'ringan', 'selesai', 'berhasil', 150000],
            ['M002', $admin, 1, 25, 'sedang', 'selesai', 'berhasil', 450000],
            ['M004', $admin, 2, 14, 'ringan', 'selesai', 'berhasil', 200000],
            ['M005', $akunTeknisi, 0, 6, 'berat', 'diproses', 'belum_berhasil', 1250000],
            ['M009', $admin, 3, 3, 'sedang', 'diproses', 'belum_berhasil', 300000],
        ];

        foreach ($dataLaporan as [$kode, $pelapor, $t, $hariLalu, $tingkat, $status, $hasil, $biaya]) {
            $laporan = LaporanKerusakan::create([
                'mesin_id' => $mesin[$kode]->id,
                'pelapor_id' => $pelapor->id,
                'teknisi_id' => $teknisi[$t]->id,
                'tanggal_kerusakan' => now()->subDays($hariLalu)->toDateString(),
                'tingkat_kerusakan' => $tingkat,
                'deskripsi_kerusakan' => 'Gangguan pada ' . $mesin[$kode]->nama_mesin,
                'status' => $status,
            ]);

            RiwayatPerbaikan::create([
                'laporan_kerusakan_id' => $laporan->id,
                'tanggal_perbaikan' => now()->subDays(max($hariLalu - 1, 0))->toDateString(),
                'tindakan_perbaikan' => $hasil === 'berhasil'
                    ? 'Penggantian komponen dan pengujian ulang'
                    : 'Pemeriksaan awal, menunggu komponen pengganti',
                'hasil_perbaikan' => $hasil,
                'biaya_perbaikan' => $biaya,
                'catatan' => null,
            ]);
        }
    }
}