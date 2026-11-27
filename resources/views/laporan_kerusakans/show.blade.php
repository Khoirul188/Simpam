@extends('layouts.app')

@section('title', 'Detail Laporan Kerusakan')

@section('content')
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
            <h5>Laporan #{{ $laporan->id }}</h5>
            <div><x-badge :value="$laporan->tingkat_kerusakan" /> <x-badge :value="$laporan->status" /></div>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Mesin</dt>
            <dd class="col-sm-9">
                <a href="{{ route('mesin.show', $laporan->mesin) }}">{{ $laporan->mesin->kode_mesin }} - {{ $laporan->mesin->nama_mesin }}</a>
                <x-badge :value="$laporan->mesin->kondisi" />
            </dd>
            <dt class="col-sm-3">Tanggal kerusakan</dt><dd class="col-sm-9">{{ $laporan->tanggal_kerusakan->format('d-m-Y') }}</dd>
            <dt class="col-sm-3">Pelapor</dt><dd class="col-sm-9">{{ $laporan->pelapor->name }}</dd>
            <dt class="col-sm-3">Teknisi</dt><dd class="col-sm-9">{{ $laporan->teknisi->nama_teknisi ?? 'Belum ditugaskan' }}</dd>
            <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $laporan->deskripsi_kerusakan }}</dd>
        </dl>
    </div></div>

    <div class="card mb-3">
        <div class="card-header">Catatan perbaikan</div>
        <div class="card-body">
            @if ($laporan->riwayat)
                <dl class="row mb-3">
                    <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ $laporan->riwayat->tanggal_perbaikan->format('d-m-Y') }}</dd>
                    <dt class="col-sm-3">Tindakan</dt><dd class="col-sm-9">{{ $laporan->riwayat->tindakan_perbaikan }}</dd>
                    <dt class="col-sm-3">Hasil</dt><dd class="col-sm-9"><x-badge :value="$laporan->riwayat->hasil_perbaikan" /></dd>
                    <dt class="col-sm-3">Biaya</dt><dd class="col-sm-9">Rp {{ number_format($laporan->riwayat->biaya_perbaikan, 0, ',', '.') }}</dd>
                </dl>
                @if (auth()->user()->bolehKerjakan($laporan->teknisi_id))
                    <a href="{{ route('riwayat-perbaikan.edit', $laporan->riwayat) }}" class="btn btn-sm btn-outline-primary">Ubah catatan perbaikan</a>
                @endif
            @elseif ($laporan->teknisi_id && auth()->user()->bolehKerjakan($laporan->teknisi_id))
                <p class="text-muted">Belum ada catatan perbaikan.</p>
                <a href="{{ route('riwayat-perbaikan.create', ['laporan' => $laporan->id]) }}" class="btn btn-sm btn-primary">Catat perbaikan</a>
            @else
                <p class="text-muted mb-0">Belum ada catatan perbaikan. Catatan dapat dibuat setelah teknisi ditugaskan.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('laporan-kerusakan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection