<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class KategoriController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('role:admin', except: ['index', 'show'])];
    }

    public function index(Request $request)
    {
        $kategoris = Kategori::withCount('mesins')
            ->when($request->q, fn ($q, $v) => $q->where('nama_kategori', 'like', "%{$v}%"))
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategoris.form', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->validated($request));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Kategori $kategori)
    {
        $kategori->load('mesins');

        return view('kategoris.show', compact('kategori'));
    }

    public function edit(Kategori $kategori)
    {
        return view('kategoris.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validated($request, $kategori));

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->mesins()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh mesin, tidak dapat dihapus.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama_kategori' => [
                'required', 'string', 'max:100',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori),
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }
}