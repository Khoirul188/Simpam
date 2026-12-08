<?php

namespace App\Http\Controllers;

use App\Models\JadwalPerawatan;
use App\Models\Mesin;
use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JadwalPerawatanController extends Controller implements HasMiddleware
{
    public const STATUS = [
        'dijadwalkan' => 'Dijadwalkan',
        'proses' => 'Proses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const JENIS = ['Pemeriksaan rutin', 'Pembersihan mesin', 'Pelumasan', 'Penggantian komponen'];

    public static function middleware(): array
    {
        return [new Middleware('role:admin', except: ['index', 'show', 'updateStatus'])];
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $jadwals = JadwalPerawatan::untukPengguna($user)
            ->with(['mesin', 'teknisi'])
            ->when($request->tanggal, fn ($q, $v) => $q->whereDate('tanggal_perawatan', $v))
            ->when($request->mesin_id, fn ($q, $v) => $q->where('mesin_id', $v))
            ->when($user->isAdmin() ? $request->teknisi_id : null, fn ($q, $v) => $q->where('teknisi_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('tanggal_perawatan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('jadwal_perawatans.index', [
            'jadwals' => $jadwals,
            'mesins' => $this->opsiMesin(),
            'teknisis' => Teknisi::orderBy('nama_teknisi')->pluck('nama_teknisi', 'id'),
            'statusList' => self::STATUS,
        ]);
    }

    public function create()
    {
        return view('jadwal_perawatans.form', $this->formData(new JadwalPerawatan([
            'tanggal_perawatan' => now()->toDateString(),
            'status' => 'dijadwalkan',
        ])));
    }

    public function store(Request $request)
    {
        JadwalPerawatan::create($this->validated($request) + [
            'user_id' => $request->user()->id,
            'status' => 'dijadwalkan',
        ]);

        return redirect()->route('jadwal-perawatan.index')->with('success', 'Jadwal perawatan berhasil dibuat.');
    }

    public function show(Request $request, JadwalPerawatan $jadwal)
    {
        $user = $request->user();
        abort_unless($user->bolehKerjakan($jadwal->teknisi_id), 403);

        $jadwal->load(['mesin.kategori', 'teknisi', 'pembuat']);

        return view('jadwal_perawatans.show', [
            'jadwal' => $jadwal,
            'transisi' => $this->transisi($user, $jadwal),
        ]);
    }

    public function edit(JadwalPerawatan $jadwal)
    {
        return view('jadwal_perawatans.form', $this->formData($jadwal));
    }

    public function update(Request $request, JadwalPerawatan $jadwal)
    {
        $jadwal->update($this->validated($request, true));

        return redirect()->route('jadwal-perawatan.index')->with('success', 'Jadwal perawatan berhasil diperbarui.');
    }

    public function destroy(JadwalPerawatan $jadwal)
    {
        if ($jadwal->status === 'proses') {
            return back()->with('error', 'Jadwal sedang diproses. Batalkan jadwal terlebih dahulu sebelum dihapus.');
        }

        $jadwal->delete();

        return redirect()->route('jadwal-perawatan.index')->with('success', 'Jadwal perawatan berhasil dihapus.');
    }

    /** Perubahan progres: dipakai admin maupun teknisi pemilik jadwal. */
    public function updateStatus(Request $request, JadwalPerawatan $jadwal)
    {
        $user = $request->user();
        abort_unless($user->bolehKerjakan($jadwal->teknisi_id), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in($this->transisi($user, $jadwal))],
            'kondisi_mesin' => [Rule::requiredIf($request->input('status') === 'selesai'), 'nullable', Rule::in(['baik', 'rusak'])],
        ], [
            'status.in' => 'Perubahan status tersebut tidak diizinkan.',
            'kondisi_mesin.required' => 'Pilih kondisi mesin setelah perawatan.',
        ]);

        DB::transaction(function () use ($jadwal, $data) {
            $jadwal->update(['status' => $data['status']]);
            $mesin = $jadwal->mesin;

            if ($data['status'] === 'proses' && $mesin->kondisi === 'baik') {
                $mesin->update(['kondisi' => 'perawatan']);
            }

            if ($data['status'] === 'selesai') {
                $mesin->update(['kondisi' => $data['kondisi_mesin']]);
            }

            if ($data['status'] === 'dibatalkan'
                && $mesin->kondisi === 'perawatan'
                && ! $mesin->jadwals()->where('status', 'proses')->exists()) {
                $mesin->update(['kondisi' => 'baik']);
            }
        });

        return redirect()->route('jadwal-perawatan.show', $jadwal)->with('success', 'Status jadwal berhasil diperbarui.');
    }

    /** Daftar status tujuan yang boleh dipilih pengguna dari status saat ini. */
    private function transisi(User $user, JadwalPerawatan $jadwal): array
    {
        $admin = [
            'dijadwalkan' => ['proses', 'dibatalkan'],
            'proses' => ['selesai', 'dibatalkan'],
            'dibatalkan' => ['dijadwalkan'],
        ];

        $teknisi = [
            'dijadwalkan' => ['proses'],
            'proses' => ['selesai'],
        ];

        return ($user->isAdmin() ? $admin : $teknisi)[$jadwal->status] ?? [];
    }

    private function opsiMesin()
    {
        return Mesin::orderBy('kode_mesin')->get()
            ->mapWithKeys(fn ($m) => [$m->id => "{$m->kode_mesin} - {$m->nama_mesin}"]);
    }

    private function formData(JadwalPerawatan $jadwal): array
    {
        return [
            'jadwal' => $jadwal,
            'mesins' => $this->opsiMesin(),
            'teknisis' => Teknisi::orderBy('nama_teknisi')->pluck('nama_teknisi', 'id'),
            'jenisList' => array_combine(self::JENIS, self::JENIS),
            'statusList' => self::STATUS,
        ];
    }

    private function validated(Request $request, bool $ubah = false): array
    {
        $rules = [
            'mesin_id' => ['required', 'exists:mesins,id'],
            'teknisi_id' => ['required', 'exists:teknisis,id'],
            'tanggal_perawatan' => ['required', 'date'],
            'waktu_mulai' => ['required', 'date_format:H:i'],
            'waktu_selesai' => ['required', 'date_format:H:i', 'after:waktu_mulai'],
            'jenis_perawatan' => ['required', Rule::in(self::JENIS)],
            'deskripsi' => ['nullable', 'string'],
        ];

        if ($ubah) {
            $rules['status'] = ['required', Rule::in(array_keys(self::STATUS))];
        }

        $data = $request->validate($rules);

        // Simpan dalam format H:i:s agar perbandingan jam konsisten.
        $data['waktu_mulai'] .= ':00';
        $data['waktu_selesai'] .= ':00';

        // Mesin atau teknisi yang sama tidak boleh punya dua jadwal aktif yang jamnya tumpang tindih.
        $bentrok = JadwalPerawatan::whereDate('tanggal_perawatan', $data['tanggal_perawatan'])
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->where(fn ($q) => $q->where('mesin_id', $data['mesin_id'])->orWhere('teknisi_id', $data['teknisi_id']))
            ->where('waktu_mulai', '<', $data['waktu_selesai'])
            ->where('waktu_selesai', '>', $data['waktu_mulai'])
            ->when($request->route('jadwal'), fn ($q, $j) => $q->where('id', '!=', $j->id))
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'waktu_mulai' => 'Bentrok dengan jadwal lain (mesin atau teknisi yang sama) pada jam tersebut.',
            ]);
        }

        return $data;
    }
}