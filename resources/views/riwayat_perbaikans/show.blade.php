@extends('layouts.app')

@section('title', 'Detail Riwayat Perbaikan')

@section('content')
    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
            <h5>Perbaikan laporan #{{ $riwayat->laporan->id }}</h5>
            <x-badge :value="$riwayat->hasil_perbaikan" />
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Mesin</dt>
            <dd class="col-sm-9">{{ $riwayat->laporan->mesin->kode_mesin }} - {{ $riwayat->laporan->mesin->nama_mesin }}
                <x-badge :value="$riwayat->laporan->mesin->kondisi" /></dd>
            <dt class="col-sm-3">Teknisi</dt><dd class="col-sm-9">{{ $riwayat->laporan->teknisi->nama_teknisi ?? '-' }}</dd>
            <dt class="col-sm-3">Kerusakan</dt><dd class="col-sm-9">{{ $riwayat->laporan->deskripsi_kerusakan }}</dd>
            <dt class="col-sm-3">Tanggal perbaikan</dt><dd class="col-sm-9">{{ $riwayat->tanggal_perbaikan->format('d-m-Y') }}</dd>
            <dt class="col-sm-3">Tindakan</dt><dd class="col-sm-9">{{ $riwayat->tindakan_perbaikan }}</dd>
            <dt class="col-sm-3">Biaya</dt><dd class="col-sm-9">Rp {{ number_format($riwayat->biaya_perbaikan, 0, ',', '.') }}</dd>
            <dt class="col-sm-3">Catatan</dt><dd class="col-sm-9">{{ $riwayat->catatan ?? '-' }}</dd>
            <dt class="col-sm-3">Status laporan</dt><dd class="col-sm-9"><x-badge :value="$riwayat->laporan->status" /></dd>
        </dl>
    </div></div>

    <a href="{{ route('riwayat-perbaikan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection