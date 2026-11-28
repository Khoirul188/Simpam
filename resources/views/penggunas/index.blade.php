@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <form method="GET" class="row g-2" style="flex: 1 1 0; min-width: 0">
            <div class="col-auto"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email..."></div>
            <div class="col-auto">
                <select name="role" class="form-select">
                    <option value="">Semua peran</option>
                    @foreach ($roleList as $key => $label)
                        <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary">Cari</button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
        <a href="{{ route('pengguna.create') }}" class="btn btn-primary ms-auto align-self-start">+ Tambah</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Profil teknisi</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><x-badge :value="$u->role" /></td>
                        <td>{{ $u->teknisi->nama_teknisi ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('pengguna.edit', $u) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @if ($u->id !== auth()->id())
                                <x-hapus :action="route('pengguna.destroy', $u)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $users->links() }}</div>
    </div>
@endsection