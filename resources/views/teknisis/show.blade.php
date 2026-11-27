@extends('layouts.app')

@section('title', 'Detail Teknisi')

@section('content')
    <div class="card mb-3"><div class="card-body">
        <h5>{{ $teknisi->nama_teknisi }} <small class="text-muted">({{ $teknisi->nip }})</small></h5>
        <dl class="row mb-0">
            <dt class="col-sm-3">Spesialisasi</dt><dd class="col-sm-9">{{ $teknisi->spesialisasi ?? '-' }}</dd>
            <dt class="col-sm-3">No. HP</dt><dd class="col-sm-9">{{ $teknisi->no_hp ?? '-' }}</dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $teknisi->alamat ?? '-' }}</dd>
            <dt class="col-sm-3">Akun login</dt><dd class="col-sm-9">{{ $teknisi->user->email ?? 'Belum terhubung' }}</dd>
        </dl>
    </div></div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">Jadwal perawatan terakhir</div>
                <ul class="list-group list-group-flush">
                    @forelse ($teknisi->jadwals as $j)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $j->tanggal_perawatan->format('d-m-Y') }} - {{ $j->mesin->kode_mesin }}</span>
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
                <div class="card-header">Laporan yang ditangani</div>
                <ul class="list-group list-group-flush">
                    @forelse ($teknisi->laporans as $l)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $l->tanggal_kerusakan->format('d-m-Y') }} - {{ $l->mesin->kode_mesin }}</span>
                            <x-badge :value="$l->status" />
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada laporan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <a href="{{ route('teknisi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection