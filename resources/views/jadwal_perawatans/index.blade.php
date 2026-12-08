@extends('layouts.app')

@section('title', 'Jadwal Perawatan')

@section('content')
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <form method="GET" class="row g-2" style="flex: 1 1 0; min-width: 0">
            <div class="col-auto"><input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control"></div>
            <div class="col-auto">
                <select name="mesin_id" class="form-select">
                    <option value="">Semua mesin</option>
                    @foreach ($mesins as $id => $label)
                        <option value="{{ $id }}" @selected((string) request('mesin_id') === (string) $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if (auth()->user()->isAdmin())
                <div class="col-auto">
                    <select name="teknisi_id" class="form-select">
                        <option value="">Semua teknisi</option>
                        @foreach ($teknisis as $id => $nama)
                            <option value="{{ $id }}" @selected((string) request('teknisi_id') === (string) $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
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
                <a href="{{ route('jadwal-perawatan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('jadwal-perawatan.create') }}" class="btn btn-primary ms-auto align-self-start text-nowrap">+ Tambah</a>
        @endif
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th><th>Waktu</th><th>Mesin</th><th>Teknisi</th><th>Jenis</th><th>Status</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($jadwals as $j)
                    <tr>
                        <td>{{ $j->tanggal_perawatan->format('d-m-Y') }}</td>
                        <td>{{ $j->rentang_waktu }}</td>
                        <td>{{ $j->mesin->kode_mesin }} - {{ $j->mesin->nama_mesin }}</td>
                        <td>{{ $j->teknisi->nama_teknisi }}</td>
                        <td>{{ $j->jenis_perawatan }}</td>
                        <td><x-badge :value="$j->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('jadwal-perawatan.show', $j) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('jadwal-perawatan.edit', $j) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <x-hapus :action="route('jadwal-perawatan.destroy', $j)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal perawatan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $jadwals->links() }}</div>
    </div>
@endsection