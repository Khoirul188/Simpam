<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\RiwayatPerbaikan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RiwayatPerbaikanController extends Controller implements HasMiddleware
{
    public const HASIL = ['berhasil' => 'Berhasil', 'belum_berhasil' => 'Belum berhasil'];

    public static function middleware(): array
    {
        return [new Middleware('role:admin', only: ['destroy'])];
    }

    public function index(Request $request)
    {
        $riwayats = RiwayatPerbaikan::untukPengguna($request->user())
            ->with(['laporan.mesin', 'laporan.teknisi'])
            ->when($request->hasil, fn ($q, $v) => $q->where('hasil_perbaikan', $v))
            ->orderByDesc('tanggal_perbaikan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('riwayat_perbaikans.index', ['riwayats' => $riwayats, 'hasilList' => self::HASIL]);
    }

    public function create(Request $request)
    {
        return view('riwayat_perbaikans.form', [
            'riwayat' => new RiwayatPerbaikan([
                'laporan_kerusakan_id' => $request->query('laporan'),
                'tanggal_perbaikan' => now()->toDateString(),
                'biaya_perbaikan' => 0,
            ]),
            'laporans' => $this->laporanTersedia($request->user()),
            'hasilList' => self::HASIL,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'laporan_kerusakan_id' => ['required', 'exists:laporan_kerusakans,id', 'unique:riwayat_perbaikans,laporan_kerusakan_id'],
        ] + $this->rules());

        $laporan = LaporanKerusakan::findOrFail($data['laporan_kerusakan_id']);
        abort_unless($user->bolehKerjakan($laporan->teknisi_id), 403);

        if (! $laporan->teknisi_id) {
            return back()->withInput()->withErrors(['laporan_kerusakan_id' => 'Laporan ini belum ditugaskan ke teknisi.']);
        }

        DB::transaction(function () use ($data) {
            $riwayat = RiwayatPerbaikan::create($data);
            $this->sinkron($riwayat);
        });

        return redirect()->route('riwayat-perbaikan.index')->with('success', 'Catatan perbaikan berhasil disimpan.');
    }

    public function show(Request $request, RiwayatPerbaikan $riwayat)
    {
        $this->izinkan($request->user(), $riwayat);
        $riwayat->load(['laporan.mesin', 'laporan.teknisi', 'laporan.pelapor']);

        return view('riwayat_perbaikans.show', compact('riwayat'));
    }

    public function edit(Request $request, RiwayatPerbaikan $riwayat)
    {
        $this->izinkan($request->user(), $riwayat);
        $riwayat->load('laporan.mesin');

        return view('riwayat_perbaikans.form', [
            'riwayat' => $riwayat,
            'laporans' => [],
            'hasilList' => self::HASIL,
        ]);
    }

    public function update(Request $request, RiwayatPerbaikan $riwayat)
    {
        $this->izinkan($request->user(), $riwayat);
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($riwayat, $data) {
            $riwayat->update($data);
            $this->sinkron($riwayat);
        });

        return redirect()->route('riwayat-perbaikan.index')->with('success', 'Catatan perbaikan berhasil diperbarui.');
    }

    public function destroy(RiwayatPerbaikan $riwayat)
    {
        DB::transaction(function () use ($riwayat) {
            $laporan = $riwayat->laporan;
            $riwayat->delete();

            $laporan->update(['status' => 'diproses']);
            $laporan->mesin->update(['kondisi' => 'rusak']);
        });

        return redirect()->route('riwayat-perbaikan.index')
            ->with('success', 'Catatan dihapus. Laporan kembali berstatus diproses dan mesin berkondisi rusak.');
    }

    /** Samakan status laporan dan kondisi mesin dengan hasil perbaikan. */
    private function sinkron(RiwayatPerbaikan $riwayat): void
    {
        $laporan = $riwayat->laporan()->with('mesin')->first();
        $mesin = $laporan->mesin;

        if ($riwayat->hasil_perbaikan === 'berhasil') {
            $laporan->update(['status' => 'selesai']);

            $adaLaporanLain = $mesin->laporans()
                ->where('id', '!=', $laporan->id)
                ->where('status', '!=', 'selesai')
                ->exists();

            if (! $adaLaporanLain) {
                $mesin->update(['kondisi' => 'baik']);
            }

            return;
        }

        $laporan->update(['status' => 'diproses']);
        $mesin->update(['kondisi' => 'rusak']);
    }

    private function izinkan(User $user, RiwayatPerbaikan $riwayat): void
    {
        abort_unless($user->bolehKerjakan($riwayat->laporan->teknisi_id), 403);
    }

    /** Laporan yang sudah ditugaskan dan belum punya catatan perbaikan. */
    private function laporanTersedia(User $user)
    {
        return LaporanKerusakan::with('mesin')
            ->whereNotNull('teknisi_id')
            ->doesntHave('riwayat')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('teknisi_id', $user->teknisiId() ?? 0))
            ->orderBy('tanggal_kerusakan')
            ->get()
            ->mapWithKeys(fn ($l) => [
                $l->id => "#{$l->id} - {$l->mesin->kode_mesin} ({$l->tanggal_kerusakan->format('d-m-Y')})",
            ]);
    }

    private function rules(): array
    {
        return [
            'tanggal_perbaikan' => ['required', 'date'],
            'tindakan_perbaikan' => ['required', 'string'],
            'hasil_perbaikan' => ['required', Rule::in(array_keys(self::HASIL))],
            'biaya_perbaikan' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}