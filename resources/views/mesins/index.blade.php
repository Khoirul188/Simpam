@extends('layouts.app')

@section('title', 'Data Mesin')

@section('content')
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama...">
            <select name="kondisi" class="form-select">
                <option value="">Semua kondisi</option>
                @foreach ($kondisiList as $key => $label)
                    <option value="{{ $key }}" @selected(request('kondisi') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary">Cari</button>
        </form>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('mesin.create') }}" class="btn btn-primary">+ Tambah</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th><th>Nama mesin</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($mesins as $m)
                    <tr>
                        <td>{{ $m->kode_mesin }}</td>
                        <td>{{ $m->nama_mesin }}</td>
                        <td>{{ $m->kategori->nama_kategori }}</td>
                        <td>{{ $m->lokasi ?? '-' }}</td>
                        <td><x-badge :value="$m->kondisi" /></td>
                        <td class="text-end">
                            <a href="{{ route('mesin.show', $m) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('mesin.edit', $m) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <x-hapus :action="route('mesin.destroy', $m)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data mesin.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $mesins->links() }}</div>
    </div>
@endsection