@extends('layouts.app')

@section('title', $riwayat->exists ? 'Ubah Catatan Perbaikan' : 'Catat Perbaikan')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $riwayat->exists ? route('riwayat-perbaikan.update', $riwayat) : route('riwayat-perbaikan.store') }}">
            @csrf
            @if ($riwayat->exists) @method('PUT') @endif

            @if ($riwayat->exists)
                <div class="alert alert-light border">
                    Laporan <strong>#{{ $riwayat->laporan->id }}</strong> -
                    {{ $riwayat->laporan->mesin->kode_mesin }} {{ $riwayat->laporan->mesin->nama_mesin }}
                    ({{ $riwayat->laporan->tanggal_kerusakan->format('d-m-Y') }})
                </div>
            @else
                <x-select name="laporan_kerusakan_id" label="Laporan kerusakan" :options="$laporans"
                    :value="$riwayat->laporan_kerusakan_id" :required="true" placeholder="-- Pilih laporan --" />
                @if (count($laporans) === 0)
                    <div class="alert alert-warning">Belum ada laporan yang siap dicatat (harus sudah ditugaskan ke teknisi dan belum punya catatan).</div>
                @endif
            @endif

            <div class="row">
                <div class="col-md-6">
                    <x-field name="tanggal_perbaikan" label="Tanggal perbaikan" type="date"
                        :value="$riwayat->tanggal_perbaikan?->format('Y-m-d')" :required="true" />
                    <x-select name="hasil_perbaikan" label="Hasil perbaikan" :options="$hasilList" :value="$riwayat->hasil_perbaikan" :required="true" placeholder="-- Pilih hasil --" />
                    <x-field name="biaya_perbaikan" label="Biaya perbaikan (Rp)" type="number" step="0.01" min="0"
                        :value="$riwayat->biaya_perbaikan ?? 0" :required="true" />
                </div>
                <div class="col-md-6">
                    <x-field name="tindakan_perbaikan" label="Tindakan perbaikan" type="textarea" :value="$riwayat->tindakan_perbaikan" :required="true" />
                    <x-field name="catatan" label="Catatan tambahan" type="textarea" :value="$riwayat->catatan" />
                </div>
            </div>

            <div class="alert alert-info py-2">
                Hasil <strong>berhasil</strong> menandai laporan selesai dan mesin baik. Hasil <strong>belum berhasil</strong> membuat laporan tetap diproses dan mesin tetap rusak.
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('riwayat-perbaikan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection