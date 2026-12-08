@extends('layouts.app')

@section('title', 'Detail Jadwal Perawatan')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $pesan) <div>{{ $pesan }}</div> @endforeach
        </div>
    @endif

    <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
            <h5>{{ $jadwal->jenis_perawatan }}</h5>
            <x-badge :value="$jadwal->status" />
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Mesin</dt>
            <dd class="col-sm-9">
                <a href="{{ route('mesin.show', $jadwal->mesin) }}">{{ $jadwal->mesin->kode_mesin }} - {{ $jadwal->mesin->nama_mesin }}</a>
                <x-badge :value="$jadwal->mesin->kondisi" />
            </dd>
            <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9">{{ $jadwal->tanggal_perawatan->format('d-m-Y') }}</dd>
            <dt class="col-sm-3">Waktu</dt><dd class="col-sm-9">{{ $jadwal->rentang_waktu }}</dd>
            <dt class="col-sm-3">Teknisi</dt><dd class="col-sm-9">{{ $jadwal->teknisi->nama_teknisi }}</dd>
            <dt class="col-sm-3">Dibuat oleh</dt><dd class="col-sm-9">{{ $jadwal->pembuat->name }}</dd>
            <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $jadwal->deskripsi ?? '-' }}</dd>
        </dl>
    </div></div>

    @php
        $label = [
            'proses' => 'Mulai kerjakan', 'selesai' => 'Tandai selesai',
            'dibatalkan' => 'Batalkan jadwal', 'dijadwalkan' => 'Jadwalkan ulang',
        ];
    @endphp

    @if (count($transisi))
        <div class="card mb-3"><div class="card-body">
            <h6>Perbarui progres</h6>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($transisi as $next)
                    <form method="POST" action="{{ route('jadwal-perawatan.status', $jadwal) }}" class="d-flex gap-2 align-items-center">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        @if ($next === 'selesai')
                            <select name="kondisi_mesin" class="form-select form-select-sm" style="width:auto" required>
                                <option value="">Kondisi mesin sekarang...</option>
                                <option value="baik">Mesin baik</option>
                                <option value="rusak">Mesin rusak</option>
                            </select>
                        @endif
                        <button class="btn btn-sm {{ $next === 'dibatalkan' ? 'btn-outline-danger' : 'btn-primary' }}">{{ $label[$next] }}</button>
                    </form>
                @endforeach
            </div>
        </div></div>
    @endif

    <a href="{{ route('jadwal-perawatan.index') }}" class="btn btn-secondary">Kembali</a>
@endsection