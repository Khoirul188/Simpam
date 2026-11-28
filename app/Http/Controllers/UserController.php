<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class UserController extends Controller implements HasMiddleware
{
    public const ROLE = ['admin' => 'Admin', 'teknisi' => 'Teknisi'];

    public static function middleware(): array
    {
        return [new Middleware('role:admin')];
    }

    public function index(Request $request)
    {
        $users = User::with('teknisi')
            ->when($request->q, function ($q, $v) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%"));
            })
            ->when($request->role, fn ($q, $v) => $q->where('role', $v))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('penggunas.index', ['users' => $users, 'roleList' => self::ROLE]);
    }

    public function create()
    {
        return view('penggunas.form', ['user' => new User(['role' => 'teknisi']), 'roleList' => self::ROLE]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        User::create($data);

        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('penggunas.form', ['user' => $pengguna, 'roleList' => self::ROLE]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate($this->aturan($pengguna));

        // Akun sendiri: peran tidak boleh diubah (mencegah admin terkunci).
        if ($pengguna->id === $request->user()->id) {
            $data['role'] = $pengguna->role;
        }

        // Akun yang sudah menjadi profil teknisi harus tetap berperan teknisi.
        if ($pengguna->teknisi && $data['role'] !== 'teknisi') {
            return back()->withInput()->withErrors(['role' => 'Akun ini terhubung ke data teknisi, peran harus tetap Teknisi.']);
        }

        // Password kosong = tidak diganti.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna)
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Akun yang sedang dipakai tidak dapat dihapus.');
        }

        if ($pengguna->teknisi()->exists() || $pengguna->jadwalDibuat()->exists() || $pengguna->laporanDilaporkan()->exists()) {
            return back()->with('error', 'Akun masih memiliki data terkait (teknisi, jadwal, atau laporan), tidak dapat dihapus.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Akun berhasil dihapus.');
    }

    private function aturan(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(array_keys(self::ROLE))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }
}