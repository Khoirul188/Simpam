<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIMPAM') - SIMPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .sidebar { width: 250px; min-height: 100vh; background: #12263f; }
        .sidebar .brand { color: #fff; font-weight: 700; letter-spacing: .5px; }
        .sidebar .nav-link { color: #c7d2e0; border-radius: .375rem; margin-bottom: 2px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1f3a5f; color: #fff; }
        @media (max-width: 767.98px) { .sidebar { width: 100%; min-height: auto; } }
    </style>
</head>
<body>
@php
    $user = auth()->user();
    // [nama route, label, pola route aktif, khusus admin?]
    $menu = [
        ['dashboard', 'Dashboard', 'dashboard', false],
        ['kategori.index', 'Kategori Mesin', 'kategori.*', false],
        ['mesin.index', 'Data Mesin', 'mesin.*', false],
        ['teknisi.index', 'Data Teknisi', 'teknisi.*', false],
        ['jadwal-perawatan.index', 'Jadwal Perawatan', 'jadwal-perawatan.*', false],
        ['laporan-kerusakan.index', 'Laporan Kerusakan', 'laporan-kerusakan.*', false],
        ['riwayat-perbaikan.index', 'Riwayat Perbaikan', 'riwayat-perbaikan.*', false],
        ['pengguna.index', 'Pengguna', 'pengguna.*', true],
    ];
@endphp

<div class="d-md-flex">
    <aside class="sidebar p-3 flex-shrink-0">
        <div class="brand fs-4 mb-1">SIMPAM</div>
        <div class="small text-secondary mb-4">Pemeliharaan Mesin Pabrik</div>
        <nav class="nav flex-column">
            @foreach ($menu as [$rute, $label, $pola, $khususAdmin])
                @if (Route::has($rute) && (! $khususAdmin || $user->isAdmin()))
                    <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="flex-grow-1">
        <header class="bg-white border-bottom px-4 py-2 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('title')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="small text-muted">{{ $user->name }} <x-badge :value="$user->role" /></span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>