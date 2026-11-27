@extends('layouts.app')

@section('title', $laporan->exists ? 'Ubah Laporan Kerusakan' : 'Buat Laporan Kerusakan')

@section('content')
    @php $admin = auth()->user()->isAdmin(); @endphp

    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $laporan->exists ? route('laporan-kerusakan.update', $laporan) : route('laporan-kerusakan.store') }}">
            @csrf
            @if ($laporan->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6">
                    @if ($laporan->exists)
                        <div class="mb-3">
                            <label class="form-label">Mesin</label>
                            <input class="form-control" value="{{ $laporan->mesin->kode_mesin }} - {{ $laporan->mesin->nama_mesin }}" disabled>
                        </div>
                    @else
                        <x-select name="mesin_id" label="Mesin" :options="$mesins" :value="$laporan->mesin_id" :required="true" placeholder="-- Pilih mesin --" />
                    @endif

                    <x-field name="tanggal_kerusakan" label="Tanggal kerusakan" type="date"
                        :value="$laporan->tanggal_kerusakan?->format('Y-m-d') ?? now()->toDateString()" :required="true" />
                    <x-select name="tingkat_kerusakan" label="Tingkat kerusakan" :options="$tingkatList" :value="$laporan->tingkat_kerusakan" :required="true" placeholder="-- Pilih tingkat --" />
                </div>
                <div class="col-md-6">
                    <x-field name="deskripsi_kerusakan" label="Deskripsi kerusakan" type="textarea" :value="$laporan->deskripsi_kerusakan" :required="true" />

                    @if ($admin)
                        <x-select name="teknisi_id" label="Tugaskan teknisi" :options="$teknisis" :value="$laporan->teknisi_id" placeholder="-- Belum ditugaskan --" />
                        @if ($laporan->exists)
                            <x-select name="status" label="Status" :options="$statusList" :value="$laporan->status" :required="true" placeholder="-- Pilih status --" />
                        @endif
                    @endif
                </div>
            </div>

            @unless ($laporan->exists)
                <div class="alert alert-warning py-2">Setelah disimpan, kondisi mesin otomatis menjadi <strong>rusak</strong>.</div>
            @endunless

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('laporan-kerusakan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection