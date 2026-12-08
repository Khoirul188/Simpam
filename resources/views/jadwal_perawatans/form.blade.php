@extends('layouts.app')

@section('title', $jadwal->exists ? 'Ubah Jadwal Perawatan' : 'Tambah Jadwal Perawatan')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $jadwal->exists ? route('jadwal-perawatan.update', $jadwal) : route('jadwal-perawatan.store') }}">
            @csrf
            @if ($jadwal->exists) @method('PUT') @endif

           <div class="row">
                <div class="col-md-6">
                    <x-select name="mesin_id" label="Mesin" :options="$mesins" :value="$jadwal->mesin_id" :required="true" placeholder="-- Pilih mesin --" />
                    <x-select name="teknisi_id" label="Teknisi penanggung jawab" :options="$teknisis" :value="$jadwal->teknisi_id" :required="true" placeholder="-- Pilih teknisi --" />
                    <x-field name="tanggal_perawatan" label="Tanggal perawatan" type="date"
                        :value="$jadwal->tanggal_perawatan?->format('Y-m-d')" :required="true" />
                    <div class="row">
                        <div class="col-6">
                            <x-field name="waktu_mulai" label="Waktu mulai" type="time"
                                :value="$jadwal->waktu_mulai ? substr($jadwal->waktu_mulai, 0, 5) : null" :required="true" />
                        </div>
                        <div class="col-6">
                            <x-field name="waktu_selesai" label="Waktu selesai" type="time"
                                :value="$jadwal->waktu_selesai ? substr($jadwal->waktu_selesai, 0, 5) : null" :required="true" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <x-select name="jenis_perawatan" label="Jenis perawatan" :options="$jenisList" :value="$jadwal->jenis_perawatan" :required="true" placeholder="-- Pilih jenis --" />
                    @if ($jadwal->exists)
                        <x-select name="status" label="Status" :options="$statusList" :value="$jadwal->status" :required="true" placeholder="-- Pilih status --" />
                    @endif
                    <x-field name="deskripsi" label="Deskripsi pekerjaan" type="textarea" :value="$jadwal->deskripsi" />
                </div>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('jadwal-perawatan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection