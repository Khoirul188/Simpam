@extends('layouts.app')

@section('title', 'Detail Mesin')

@section('content')
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
            <h5>{{ $mesin->kode_mesin }} - {{ $mesin->nama_mesin }}</h5>
            <x-badge :value="$mesin->kondisi" />
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $mesin->kategori->nama_kategori }}</dd>
            <dt class="col-sm-3">Merk / Model</dt><dd class="col-sm-9">{{ $mesin->merk ?? '-' }} / {{ $mesin->model ?? '-' }}</dd>
            <dt class="col-sm-3">Lokasi</dt><dd class="col-sm-9">{{ $mesin->lokasi ?? '-' }}</dd>
            <dt class="col-sm-3">Mulai beroperasi</dt><dd class="col-sm-9">{{ $mesin->tanggal_operasional?->format('d-m-Y') ?? '-' }}</dd>
        </dl>
    </div></div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">Jadwal perawatan terakhir</div>
                <ul class="list-group list-group-flush">
                    @forelse ($mesin->jadwals as $j)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $j->tanggal_perawatan->format('d-m-Y') }} - {{ $j->jenis_perawatan }}</span>
                            <x-badge :value="$j->status" />
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada jadwal.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">Laporan kerusakan terakhir</div>
                <ul class="list-group list-group-flush">
                    @forelse ($mesin->laporans as $l)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $l->tanggal_kerusakan->format('d-m-Y') }} - {{ ucfirst($l->tingkat_kerusakan) }}</span>
                            <x-badge :value="$l->status" />
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada laporan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <a href="{{ route('mesin.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection