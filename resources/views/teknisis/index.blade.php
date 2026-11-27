@extends('layouts.app')

@section('title', 'Data Teknisi')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIP...">
            <button class="btn btn-outline-primary">Cari</button>
        </form>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('teknisi.create') }}" class="btn btn-primary">+ Tambah</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NIP</th><th>Nama</th><th>Spesialisasi</th><th>No. HP</th><th>Akun login</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($teknisis as $t)
                    <tr>
                        <td>{{ $t->nip }}</td>
                        <td>{{ $t->nama_teknisi }}</td>
                        <td>{{ $t->spesialisasi ?? '-' }}</td>
                        <td>{{ $t->no_hp ?? '-' }}</td>
                        <td>{{ $t->user->email ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('teknisi.show', $t) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('teknisi.edit', $t) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <x-hapus :action="route('teknisi.destroy', $t)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data teknisi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $teknisis->links() }}</div>
    </div>
@endsection