<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\Mesin;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanKerusakanController extends Controller implements HasMiddleware
{
    public const TINGKAT = ['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat'];

    public const STATUS = ['dilaporkan' => 'Dilaporkan', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];

    public static function middleware(): array
    {
        return [new Middleware('role:admin', except: ['index', 'show', 'create', 'store'])];
    }

    public function index(Request $request)
    {
        $laporans = LaporanKerusakan::untukPengguna($request->user())
            ->with(['mesin', 'teknisi', 'pelapor'])
            ->when($request->tingkat, fn ($q, $v) => $q->where('tingkat_kerusakan', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('tanggal_kerusakan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('laporan_kerusakans.index', [
            'laporans' => $laporans,
            'tingkatList' => self::TINGKAT,
            'statusList' => self::STATUS,
        ]);
    }

    public function create()
    {
        return view('laporan_kerusakans.form', $this->formData(new LaporanKerusakan(['tingkat_kerusakan' => 'ringan'])));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate($this->rules($user));

        $data['pelapor_id'] = $user->id;
        $data['status'] = ! empty($data['teknisi_id']) ? 'diproses' : 'dilaporkan';

        DB::transaction(function () use ($data) {
            LaporanKerusakan::create($data);
            Mesin::whereKey($data['mesin_id'])->update(['kondisi' => 'rusak']);
        });

        return redirect()->route('laporan-kerusakan.index')->with('success', 'Laporan kerusakan berhasil dibuat. Kondisi mesin diubah menjadi rusak.');
    }

    public function show(Request $request, LaporanKerusakan $laporan)
    {
        abort_unless($laporan->bolehDilihat($request->user()), 403);

        $laporan->load(['mesin.kategori', 'pelapor', 'teknisi', 'riwayat']);

        return view('laporan_kerusakans.show', compact('laporan'));
    }

    public function edit(LaporanKerusakan $laporan)
    {
        $laporan->load('mesin');

        return view('laporan_kerusakans.form', $this->formData($laporan));
    }

    public function update(Request $request, LaporanKerusakan $laporan)
    {
        $data = $request->validate($this->rules($request->user(), true));
        $riwayat = $laporan->riwayat;
        $punyaTeknisi = ! empty($data['teknisi_id']);

        if ($data['status'] !== 'dilaporkan' && ! $punyaTeknisi) {
            return back()->withInput()->withErrors(['teknisi_id' => 'Pilih teknisi terlebih dahulu untuk status ini.']);
        }

        if ($riwayat && ! $punyaTeknisi) {
            return back()->withInput()->withErrors(['teknisi_id' => 'Laporan sudah memiliki catatan perbaikan, teknisi tidak boleh dikosongkan.']);
        }

        if ($data['status'] === 'selesai' && ! ($riwayat && $riwayat->hasil_perbaikan === 'berhasil')) {
            return back()->withInput()->withErrors(['status' => 'Laporan hanya bisa selesai setelah ada catatan perbaikan yang berhasil.']);
        }

        if ($riwayat && $riwayat->hasil_perbaikan === 'berhasil' && $data['status'] !== 'selesai') {
            return back()->withInput()->withErrors(['status' => 'Catatan perbaikan sudah berhasil. Ubah catatan perbaikan terlebih dahulu jika ingin membuka kembali laporan.']);
        }

        // Penugasan teknisi pada laporan yang masih "dilaporkan" otomatis menjadi "diproses".
        if ($data['status'] === 'dilaporkan' && $punyaTeknisi) {
            $data['status'] = 'diproses';
        }

        $laporan->update($data);

        return redirect()->route('laporan-kerusakan.index')->with('success', 'Laporan kerusakan berhasil diperbarui.');
    }

    public function destroy(LaporanKerusakan $laporan)
    {
        if ($laporan->riwayat()->exists()) {
            return back()->with('error', 'Laporan sudah memiliki riwayat perbaikan, tidak dapat dihapus.');
        }

        $laporan->delete();

        return redirect()->route('laporan-kerusakan.index')
            ->with('success', 'Laporan berhasil dihapus. Periksa kondisi mesin di menu Data Mesin jika perlu.');
    }

    private function formData(LaporanKerusakan $laporan): array
    {
        return [
            'laporan' => $laporan,
            'mesins' => Mesin::orderBy('kode_mesin')->get()
                ->mapWithKeys(fn ($m) => [$m->id => "{$m->kode_mesin} - {$m->nama_mesin}"]),
            'teknisis' => Teknisi::orderBy('nama_teknisi')->pluck('nama_teknisi', 'id'),
            'tingkatList' => self::TINGKAT,
            'statusList' => self::STATUS,
        ];
    }

    private function rules(User $user, bool $ubah = false): array
    {
        $rules = [
            'tanggal_kerusakan' => ['required', 'date'],
            'tingkat_kerusakan' => ['required', Rule::in(array_keys(self::TINGKAT))],
            'deskripsi_kerusakan' => ['required', 'string'],
        ];

        if (! $ubah) {
            $rules['mesin_id'] = ['required', 'exists:mesins,id'];
        }

        if ($user->isAdmin()) {
            $rules['teknisi_id'] = ['nullable', 'exists:teknisis,id'];

            if ($ubah) {
                $rules['status'] = ['required', Rule::in(array_keys(self::STATUS))];
            }
        }

        return $rules;
    }
}