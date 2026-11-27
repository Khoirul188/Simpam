<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIMPAM') - SIMPAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --lime: #c8f169; --lime-dark: #9bd12a; --ink: #0a0a0a; --muted: #8b8b85; --line: #efefeb; --bg: #f3f3f1; }
        body { font-family: 'Figtree', system-ui, 'Segoe UI', Roboto, sans-serif; background: #e4e4e1; color: #161616; font-size: 14px; }

        /* Bingkai dan sidebar */
        .app-frame { display: flex; max-width: 1380px; margin: 24px auto; border-radius: 22px; overflow: hidden; background: var(--bg); box-shadow: 0 24px 70px rgba(0, 0, 0, .14); }
        .side { width: 224px; flex-shrink: 0; background: var(--ink); padding: 22px 14px; }
        .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-weight: 700; font-size: 18px; margin: 0 8px 22px; }
        .brand svg { width: 28px; height: 28px; }
        .nav-title { font-size: 11px; letter-spacing: .09em; text-transform: uppercase; color: #6c6c67; margin: 20px 10px 8px; }
        .side-link { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 12px; margin-bottom: 2px; border: 0; border-radius: 10px;
            background: none; color: #d4d4cf; text-decoration: none; font-size: 14px; text-align: left; }
        .side-link:hover { background: #1a1a1a; color: #fff; }
        .side-link.active { background: #262626; color: #fff; }
        .side-link i { font-size: 17px; }

        /* Topbar */
        .main { flex: 1; min-width: 0; padding: 22px 24px 26px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
        .topbar h1 { margin: 0; font-size: 27px; font-weight: 600; }
        .search-box { display: flex; align-items: center; gap: 10px; width: 340px; max-width: 100%; height: 46px; padding: 0 14px; border-radius: 12px; background: #fff; color: #9a9a94; }
        .search-box input { flex: 1; border: 0; outline: 0; background: transparent; font: inherit; color: #161616; min-width: 0; }
        .user-chip { display: flex; align-items: center; gap: 10px; background: #fff; border-radius: 14px; padding: 6px 12px 6px 6px; }
        .avatar { width: 36px; height: 36px; border-radius: 10px; background: var(--lime); color: var(--ink); display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
        .bell { position: relative; width: 46px; height: 46px; border-radius: 12px; background: #fff; display: flex; align-items: center; justify-content: center; color: #444; font-size: 19px; text-decoration: none; }
        .bell .titik { position: absolute; top: 11px; right: 12px; width: 8px; height: 8px; border-radius: 50%; background: #f0464b; border: 2px solid #fff; }

        /* Bootstrap disesuaikan agar halaman modul ikut serasi */
        .card { border: 0; border-radius: 16px; }
        .table thead th { font-size: .8rem; font-weight: 500; color: #6b6b66; }
        .btn-primary { --bs-btn-bg: #0a0a0a; --bs-btn-border-color: #0a0a0a; --bs-btn-hover-bg: #262626; --bs-btn-hover-border-color: #262626;
            --bs-btn-active-bg: #262626; --bs-btn-active-border-color: #262626; --bs-btn-disabled-bg: #0a0a0a; }
        .btn-outline-primary { --bs-btn-color: #0a0a0a; --bs-btn-border-color: #cfcfca; --bs-btn-hover-bg: #0a0a0a;
            --bs-btn-hover-border-color: #0a0a0a; --bs-btn-active-bg: #0a0a0a; --bs-btn-active-border-color: #0a0a0a; }
        .form-control:focus, .form-select:focus { border-color: var(--lime-dark); box-shadow: 0 0 0 .2rem rgba(200, 241, 105, .35); }
        .alert-success { background: #eefad2; border: 0; color: #2f4a00; }
        .badge { font-weight: 500; border-radius: 999px; padding: .4em .75em; }
        .badge.bg-success { background: #e4f6b8 !important; color: #3a5a00; }
        .badge.bg-danger { background: #fde2e2 !important; color: #b42318; }
        .badge.bg-warning { background: #fff1cc !important; color: #8a5a00; }
        .badge.bg-primary { background: #dbe8ff !important; color: #1d4ed8; }
        .badge.bg-info { background: #d9f1fb !important; color: #0b6b8a; }
        .badge.bg-secondary { background: #ececE8 !important; color: #55554f; }
        .badge.bg-dark { background: #1a1a1a !important; color: #fff; }

        @media (max-width: 900px) { .app-frame { flex-direction: column; margin: 0; border-radius: 0; } .side { width: 100%; } }
    </style>
    @stack('styles')
</head>
<body>
@php
    $user = auth()->user();
    $adaLaporanBaru = \App\Models\LaporanKerusakan::untukPengguna($user)->where('status', 'dilaporkan')->exists();

    // judul grup => [[nama route, label, pola route aktif, ikon, khusus admin?]]
    $grup = [
        'Utama' => [['dashboard', 'Dashboard', 'dashboard', 'bi-grid-1x2', false]],
        'Data master' => [
            ['kategori.index', 'Kategori Mesin', 'kategori.*', 'bi-tag', false],
            ['mesin.index', 'Data Mesin', 'mesin.*', 'bi-gear', false],
            ['teknisi.index', 'Data Teknisi', 'teknisi.*', 'bi-people', false],
        ],
        'Pemeliharaan' => [
            ['jadwal-perawatan.index', 'Jadwal Perawatan', 'jadwal-perawatan.*', 'bi-calendar-check', false],
            ['laporan-kerusakan.index', 'Laporan Kerusakan', 'laporan-kerusakan.*', 'bi-exclamation-triangle', false],
            ['riwayat-perbaikan.index', 'Riwayat Perbaikan', 'riwayat-perbaikan.*', 'bi-clock-history', false],
        ],
        'Pengaturan' => [['pengguna.index', 'Pengguna', 'pengguna.*', 'bi-person', true]],
    ];
@endphp

<div class="app-frame">
    <aside class="side">
        <div class="brand">
            <svg viewBox="0 0 24 24"><path d="M12 2l9 5v10l-9 5-9-5V7z" fill="#c8f169"/><path d="M12 8l5 3-5 3-5-3z" fill="#0a0a0a"/></svg>
            SIMPAM
        </div>

        @foreach ($grup as $judul => $items)
            @php
                $tampil = collect($items)->filter(fn ($i) => Route::has($i[0]) && (! $i[4] || $user->isAdmin()));
            @endphp
            @if ($tampil->isNotEmpty())
                <div class="nav-title">{{ $judul }}</div>
                @foreach ($tampil as [$rute, $label, $pola, $ikon])
                    <a href="{{ route($rute) }}" class="side-link {{ request()->routeIs($pola) ? 'active' : '' }}">
                        <i class="bi {{ $ikon }}"></i> {{ $label }}
                    </a>
                @endforeach
            @endif
        @endforeach

        <div class="nav-title">Akun</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="side-link"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </aside>

    <section class="main">
        <header class="topbar">
            <h1>@yield('title')</h1>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <form class="search-box" method="GET" action="{{ Route::has('mesin.index') ? route('mesin.index') : '#' }}">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" placeholder="Cari mesin (kode atau nama)...">
                </form>
                <div class="user-chip">
                    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    <div class="lh-sm">
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <small class="text-muted">{{ $user->isAdmin() ? 'Admin' : 'Teknisi' }}</small>
                    </div>
                </div>
                <a class="bell" href="{{ Route::has('laporan-kerusakan.index') ? route('laporan-kerusakan.index', ['status' => 'dilaporkan']) : '#' }}" title="Laporan baru">
                    <i class="bi bi-bell"></i>
                    @if ($adaLaporanBaru) <span class="titik"></span> @endif
                </a>
            </div>
        </header>

        <main>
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
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>