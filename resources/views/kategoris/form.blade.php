@extends('layouts.app')

@section('title', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}">
            @csrf
            @if ($kategori->exists) @method('PUT') @endif

            <x-field name="nama_kategori" label="Nama kategori" :value="$kategori->nama_kategori" :required="true" />
            <x-field name="deskripsi" label="Deskripsi" type="textarea" :value="$kategori->deskripsi" />

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection