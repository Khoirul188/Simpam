@extends('layouts.app')

@section('title', 'Laporan Kerusakan')

@section('content')
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <form method="GET" class="row g-2">
            <div class="col-auto">
                <select name="tingkat" class="form-select">
                    <option value="">Semua tingkat</option>
                    @foreach ($tingkatList as $key => $label)
                        <option value="{{ $key }}" @selected(request('tingkat') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach ($statusList as $key => $label)
                        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary">Filter</button>
                <a href="{{ route('laporan-kerusakan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
        <a href="{{ route('laporan-kerusakan.create') }}" class="btn btn-primary">+ Buat laporan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th><th>Mesin</th><th>Tingkat</th><th>Pelapor</th><th>Teknisi</th><th>Status</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($laporans as $l)
                    <tr>
                        <td>{{ $l->tanggal_kerusakan->format('d-m-Y') }}</td>
                        <td>{{ $l->mesin->kode_mesin }} - {{ $l->mesin->nama_mesin }}</td>
                        <td><x-badge :value="$l->tingkat_kerusakan" /></td>
                        <td>{{ $l->pelapor->name }}</td>
                        <td>{{ $l->teknisi->nama_teknisi ?? '-' }}</td>
                        <td><x-badge :value="$l->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('laporan-kerusakan.show', $l) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('laporan-kerusakan.edit', $l) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <x-hapus :action="route('laporan-kerusakan.destroy', $l)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan kerusakan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $laporans->links() }}</div>
    </div>
@endsection