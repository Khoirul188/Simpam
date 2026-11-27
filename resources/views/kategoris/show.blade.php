@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
    <div class="card mb-3"><div class="card-body">
        <h5>{{ $kategori->nama_kategori }}</h5>
        <p class="text-muted mb-0">{{ $kategori->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
    </div></div>

    <div class="card">
        <div class="card-header">Mesin dalam kategori ini ({{ $kategori->mesins->count() }})</div>
        <ul class="list-group list-group-flush">
            @forelse ($kategori->mesins as $m)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $m->kode_mesin }} - {{ $m->nama_mesin }}</span>
                    <x-badge :value="$m->kondisi" />
                </li>
            @empty
                <li class="list-group-item text-muted">Belum ada mesin.</li>
            @endforelse
        </ul>
    </div>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection