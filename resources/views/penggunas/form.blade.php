@extends('layouts.app')

@section('title', $user->exists ? 'Ubah Akun' : 'Tambah Akun')

@section('content')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ $user->exists ? route('pengguna.update', $user) : route('pengguna.store') }}">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div class="row">
                <div class="col-md-6">
                    <x-field name="name" label="Nama" :value="$user->name" :required="true" />
                    <x-field name="email" label="Email" type="email" :value="$user->email" :required="true" />
                    <x-select name="role" label="Peran" :options="$roleList" :value="$user->role" :required="true"
                        :disabled="$user->id === auth()->id()" />
                    @if ($user->id === auth()->id())
                        <input type="hidden" name="role" value="{{ $user->role }}">
                    @endif
                </div>
                <div class="col-md-6">
                    <x-field name="password" label="Password" type="password" :required="! $user->exists" />
                    <x-field name="password_confirmation" label="Ulangi password" type="password" :required="! $user->exists" />
                    @if ($user->exists)
                        <div class="form-text mb-3">Kosongkan password jika tidak ingin menggantinya.</div>
                    @endif
                </div>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div></div>
@endsection