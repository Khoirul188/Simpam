@extends('layouts.app')

@section('title', $teknisi->exists ? 'Ubah Teknisi' : 'Tambah Teknisi')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $teknisi->exists ? route('teknisi.update', $teknisi) : route('teknisi.store') }}">
            @csrf
            @if ($teknisi->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" class="form-control" disabled
                            value="{{ $teknisi->exists ? $teknisi->nip : \App\Models\Teknisi::nipBerikutnya() }}">
                        <div class="form-text">Dibuat otomatis.</div>
                    </div>
                    <x-field name="nama_teknisi" label="Nama teknisi" :value="$teknisi->nama_teknisi" :required="true" />
                    <x-field name="no_hp" label="No. HP" :value="$teknisi->no_hp" />
                </div>
                <div class="col-md-6">
                    <x-field name="spesialisasi" label="Spesialisasi" :value="$teknisi->spesialisasi" />
                    <x-select name="user_id" label="Akun login (opsional)" :options="$akuns" :value="$teknisi->user_id" placeholder="-- Tanpa akun --" />
                    <x-field name="alamat" label="Alamat" type="textarea" :value="$teknisi->alamat" />
                </div>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('teknisi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection