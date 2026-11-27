@extends('layouts.app')

@section('title', 'Kategori Mesin')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Nama kategori</th><th>Deskripsi</th><th>Jumlah mesin</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->deskripsi ?? '-' }}</td>
                        <td>{{ $k->mesins_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('kategori.show', $k) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('kategori.edit', $k) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <x-hapus :action="route('kategori.destroy', $k)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $kategoris->links() }}</div>
    </div>
@endsection