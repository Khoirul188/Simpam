@extends('layouts.app')

@section('title', $mesin->exists ? 'Ubah Mesin' : 'Tambah Mesin')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $mesin->exists ? route('mesin.update', $mesin) : route('mesin.store') }}">
            @csrf
            @if ($mesin->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6">
                    <x-select name="kategori_id" label="Kategori" :options="$kategoris" :value="$mesin->kategori_id" :required="true" />
                    <div class="mb-3">
                        <label class="form-label">Kode mesin</label>
                        <input type="text" class="form-control" disabled
                            value="{{ $mesin->exists ? $mesin->kode_mesin : \App\Models\Mesin::kodeBerikutnya() }}">
                        <div class="form-text">Dibuat otomatis.</div>
                    </div>
                    <x-field name="nama_mesin" label="Nama mesin" :value="$mesin->nama_mesin" :required="true" />
                    <x-field name="merk" label="Merk" :value="$mesin->merk" />
                </div>
                <div class="col-md-6">
                    <x-field name="model" label="Model" :value="$mesin->model" />
                    <x-field name="lokasi" label="Lokasi" :value="$mesin->lokasi" />
                    <x-field name="tanggal_operasional" label="Tanggal operasional" type="date"
                        :value="$mesin->tanggal_operasional?->format('Y-m-d')" />
                    <x-select name="kondisi" label="Kondisi" :options="$kondisiList" :value="$mesin->kondisi" :required="true" placeholder="-- Pilih kondisi --" />
                </div>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('mesin.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection