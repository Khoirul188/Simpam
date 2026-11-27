<?php

namespace App\Http\Controllers;

use App\Models\JadwalPerawatan;
use App\Models\Kategori;
use App\Models\LaporanKerusakan;
use App\Models\Mesin;
use App\Models\RiwayatPerbaikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const MINGGU = 8; // jumlah minggu pada grafik

    public function index(Request $request)
    {
        $user = $request->user();
        $hariIni = now()->toDateString();
        $awal = now()->subDays(self::MINGGU * 7 - 1)->toDateString();

        // Semua angka dihitung dari database (PRD: tidak boleh statis).
        $mesin = $this->hitung(Mesin::query(), 'kondisi', ['baik', 'rusak', 'perawatan']);
        $laporan = $this->hitung(LaporanKerusakan::untukPengguna($user), 'status', ['dilaporkan', 'diproses', 'selesai']);
        $jadwal = $this->hitung(JadwalPerawatan::untukPengguna($user), 'status', ['dijadwalkan', 'proses', 'selesai', 'dibatalkan']);

        $kategoris = Kategori::withCount('mesins')->orderByDesc('mesins_count')->orderBy('nama_kategori')->get();

        // Biaya perbaikan per minggu. Indeks terakhir (7) = minggu ini.
        $biayaMingguan = array_fill(0, self::MINGGU, 0);
        $riwayats = RiwayatPerbaikan::untukPengguna($user)
            ->whereDate('tanggal_perbaikan', '>=', $awal)
            ->get(['tanggal_perbaikan', 'biaya_perbaikan']);

        foreach ($riwayats as $r) {
            $minggu = $this->mingguLalu($r->tanggal_perbaikan->toDateString(), $hariIni);
            if ($minggu !== null) {
                $biayaMingguan[self::MINGGU - 1 - $minggu] += (float) $r->biaya_perbaikan;
            }
        }

        // Mini grafik: jumlah laporan per status, per minggu.
        $spark = [
            'dilaporkan' => array_fill(0, self::MINGGU, 0),
            'diproses' => array_fill(0, self::MINGGU, 0),
            'selesai' => array_fill(0, self::MINGGU, 0),
        ];
        $laporanMingguan = LaporanKerusakan::untukPengguna($user)
            ->whereDate('tanggal_kerusakan', '>=', $awal)
            ->get(['status', 'tanggal_kerusakan']);

        foreach ($laporanMingguan as $l) {
            $minggu = $this->mingguLalu($l->tanggal_kerusakan->toDateString(), $hariIni);
            if ($minggu !== null && isset($spark[$l->status])) {
                $spark[$l->status][self::MINGGU - 1 - $minggu]++;
            }
        }

        return view('dashboard', [
            'hariIni' => $hariIni,
            'mesin' => $mesin,
            'totalMesin' => array_sum($mesin),
            'laporan' => $laporan,
            'totalLaporan' => array_sum($laporan),
            'jadwalAktif' => $jadwal['dijadwalkan'] + $jadwal['proses'],
            'jumlahKategori' => $kategoris->count(),
            'kategoriData' => $kategoris->map(fn ($k) => ['nama' => $k->nama_kategori, 'jumlah' => $k->mesins_count])->values(),
            'biayaMingguan' => $biayaMingguan,
            'totalBiaya' => array_sum($biayaMingguan),
            'spark' => $spark,
            'mesinRusak' => Mesin::where('kondisi', 'rusak')->orderBy('kode_mesin')->limit(3)->get(),
            'jadwalMendatang' => JadwalPerawatan::untukPengguna($user)
                ->with(['mesin', 'teknisi'])
                ->whereIn('status', ['dijadwalkan', 'proses'])
                ->orderBy('tanggal_perawatan')
                ->limit(5)
                ->get(),
            'laporanTerbaru' => LaporanKerusakan::untukPengguna($user)
                ->with(['mesin', 'pelapor'])
                ->latest('tanggal_kerusakan')
                ->latest('id')
                ->limit(4)
                ->get(),
            // Dipakai JavaScript untuk pencarian, urutan, dan filter tabel.
            'mesinTabel' => Mesin::with('kategori')->orderBy('id')->limit(500)->get()
                ->map(fn ($m) => [$m->kode_mesin, $m->nama_mesin, $m->kategori->nama_kategori, $m->lokasi ?? '-', $m->kondisi])
                ->values(),
        ]);
    }

    /** Hitung jumlah baris per nilai kolom; nilai yang belum ada diisi 0. */
    private function hitung($query, string $kolom, array $nilai): array
    {
        $hasil = $query->select($kolom, DB::raw('count(*) as total'))
            ->groupBy($kolom)
            ->pluck('total', $kolom);

        $keluaran = [];
        foreach ($nilai as $n) {
            $keluaran[$n] = (int) ($hasil[$n] ?? 0);
        }

        return $keluaran;
    }

    /** Berapa minggu yang lalu (0 = 7 hari terakhir). Null jika di luar rentang grafik. */
    private function mingguLalu(string $tanggal, string $hariIni): ?int
    {
        $selisih = (int) round((strtotime($hariIni) - strtotime($tanggal)) / 86400);

        if ($selisih < 0 || $selisih >= self::MINGGU * 7) {
            return null;
        }

        return intdiv($selisih, 7);
    }
}