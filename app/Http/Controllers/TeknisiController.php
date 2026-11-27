<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class TeknisiController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('role:admin', except: ['index', 'show'])];
    }

    public function index(Request $request)
    {
        $teknisis = Teknisi::with('user')
            ->when($request->q, function ($q, $v) {
                $q->where(fn ($w) => $w->where('nama_teknisi', 'like', "%{$v}%")->orWhere('nip', 'like', "%{$v}%"));
            })
            ->orderBy('nama_teknisi')
            ->paginate(10)
            ->withQueryString();

        return view('teknisis.index', compact('teknisis'));
    }

    public function create()
    {
        return view('teknisis.form', $this->formData(new Teknisi()));
    }

    public function store(Request $request)
    {
        Teknisi::create($this->validated($request));

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil ditambahkan.');
    }

    public function show(Teknisi $teknisi)
    {
        $teknisi->load([
            'user',
            'jadwals' => fn ($q) => $q->with('mesin')->latest('tanggal_perawatan')->limit(5),
            'laporans' => fn ($q) => $q->with('mesin')->latest('tanggal_kerusakan')->limit(5),
        ]);

        return view('teknisis.show', compact('teknisi'));
    }

    public function edit(Teknisi $teknisi)
    {
        return view('teknisis.form', $this->formData($teknisi));
    }

    public function update(Request $request, Teknisi $teknisi)
    {
        $teknisi->update($this->validated($request, $teknisi));

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(Teknisi $teknisi)
    {
        if ($teknisi->jadwals()->exists() || $teknisi->laporans()->exists()) {
            return back()->with('error', 'Teknisi masih memiliki penugasan atau riwayat terkait, tidak dapat dihapus.');
        }

        $teknisi->delete();

        return redirect()->route('teknisi.index')->with('success', 'Data teknisi berhasil dihapus.');
    }

    /** Akun yang bisa dihubungkan: role teknisi yang belum terhubung (ditambah akun milik teknisi ini). */
    private function formData(Teknisi $teknisi): array
    {
        $akun = User::where('role', 'teknisi')
            ->where(function ($q) use ($teknisi) {
                $q->whereDoesntHave('teknisi');

                if ($teknisi->user_id) {
                    $q->orWhere('id', $teknisi->user_id);
                }
            })
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn ($u) => [$u->id => "{$u->name} ({$u->email})"]);

        return ['teknisi' => $teknisi, 'akuns' => $akun];
    }

    private function validated(Request $request, ?Teknisi $teknisi = null): array
    {
        return $request->validate([
            'user_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'teknisi'),
                Rule::unique('teknisis', 'user_id')->ignore($teknisi),
            ],
            'nip' => ['required', 'string', 'max:30', Rule::unique('teknisis', 'nip')->ignore($teknisi)],
            'nama_teknisi' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
        ]);
    }
}