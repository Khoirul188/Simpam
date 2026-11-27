@extends('layouts.app')

@section('title', 'Riwayat Perbaikan')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" class="d-flex gap-2">
            <select name="hasil" class="form-select">
                <option value="">Semua hasil</option>
                @foreach ($hasilList as $key => $label)
                    <option value="{{ $key }}" @selected(request('hasil') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary">Filter</button>
        </form>
        <a href="{{ route('riwayat-perbaikan.create') }}" class="btn btn-primary">+ Catat perbaikan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th><th>Laporan</th><th>Mesin</th><th>Teknisi</th><th>Hasil</th><th>Biaya</th><th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($riwayats as $r)
                    <tr>
                        <td>{{ $r->tanggal_perbaikan->format('d-m-Y') }}</td>
                        <td>#{{ $r->laporan->id }}</td>
                        <td>{{ $r->laporan->mesin->kode_mesin }}</td>
                        <td>{{ $r->laporan->teknisi->nama_teknisi ?? '-' }}</td>
                        <td><x-badge :value="$r->hasil_perbaikan" /></td>
                        <td>Rp {{ number_format($r->biaya_perbaikan, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('riwayat-perbaikan.show', $r) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <a href="{{ route('riwayat-perbaikan.edit', $r) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                            @if (auth()->user()->isAdmin())
                                <x-hapus :action="route('riwayat-perbaikan.destroy', $r)" />
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat perbaikan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $riwayats->links() }}</div>
    </div>
@endsection