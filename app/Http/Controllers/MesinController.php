<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Mesin;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class MesinController extends Controller implements HasMiddleware
{
    public const KONDISI = ['baik' => 'Baik', 'rusak' => 'Rusak', 'perawatan' => 'Perawatan'];

    public static function middleware(): array
    {
        return [new Middleware('role:admin', except: ['index', 'show'])];
    }

    public function index(Request $request)
    {
        $mesins = Mesin::with('kategori')
            ->when($request->q, function ($q, $v) {
                $q->where(fn ($w) => $w->where('kode_mesin', 'like', "%{$v}%")->orWhere('nama_mesin', 'like', "%{$v}%"));
            })
            ->when($request->kondisi, fn ($q, $v) => $q->where('kondisi', $v))
            ->orderBy('kode_mesin')
            ->paginate(10)
            ->withQueryString();

        return view('mesins.index', ['mesins' => $mesins, 'kondisiList' => self::KONDISI]);
    }

    public function create()
    {
        return view('mesins.form', $this->formData(new Mesin(['kondisi' => 'baik'])));
    }

    public function store(Request $request)
    {
        Mesin::create($this->validated($request));

        return redirect()->route('mesin.index')->with('success', 'Mesin berhasil ditambahkan.');
    }

    public function show(Mesin $mesin)
    {
        $mesin->load([
            'kategori',
            'jadwals' => fn ($q) => $q->latest('tanggal_perawatan')->limit(5),
            'laporans' => fn ($q) => $q->latest('tanggal_kerusakan')->limit(5),
        ]);

        return view('mesins.show', compact('mesin'));
    }

    public function edit(Mesin $mesin)
    {
        return view('mesins.form', $this->formData($mesin));
    }

    public function update(Request $request, Mesin $mesin)
    {
        $mesin->update($this->validated($request, $mesin));

        return redirect()->route('mesin.index')->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(Mesin $mesin)
    {
        if ($mesin->jadwals()->exists() || $mesin->laporans()->exists()) {
            return back()->with('error', 'Mesin masih memiliki jadwal atau laporan terkait, tidak dapat dihapus.');
        }

        $mesin->delete();

        return redirect()->route('mesin.index')->with('success', 'Mesin berhasil dihapus.');
    }

    private function formData(Mesin $mesin): array
    {
        return [
            'mesin' => $mesin,
            'kategoris' => Kategori::orderBy('nama_kategori')->pluck('nama_kategori', 'id'),
            'kondisiList' => self::KONDISI,
        ];
    }

    private function validated(Request $request, ?Mesin $mesin = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kode_mesin' => ['required', 'string', 'max:30', Rule::unique('mesins', 'kode_mesin')->ignore($mesin)],
            'nama_mesin' => ['required', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'tanggal_operasional' => ['nullable', 'date'],
            'kondisi' => ['required', Rule::in(array_keys(self::KONDISI))],
        ]);
    }
}