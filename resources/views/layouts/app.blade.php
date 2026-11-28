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
                html, body { height: 100%; }
        body { font-family: 'Figtree', system-ui, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: #161616; font-size: 14px; overflow: hidden; }

        /* Kerangka penuh layar: sidebar dan konten punya scroll sendiri */
        .app-frame { display: flex; height: 100vh; height: 100dvh; background: var(--bg); }
        .side { width: 240px; flex-shrink: 0; height: 100%; overflow-y: auto; background: var(--ink); padding: 22px 14px; }
        .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-weight: 700; font-size: 18px; margin: 0 8px 22px; }
        .brand svg { width: 28px; height: 28px; }
        .nav-title { font-size: 11px; letter-spacing: .09em; text-transform: uppercase; color: #6c6c67; margin: 20px 10px 8px; }
        .side-link { display: flex; align-items: center; gap: 12px; width: 100%; padding: 10px 12px; margin-bottom: 2px; border: 0; border-radius: 10px;
            background: none; color: #d4d4cf; text-decoration: none; font-size: 14px; text-align: left; }
        .side-link:hover { background: #1a1a1a; color: #fff; }
        .side-link.active { background: #262626; color: #fff; }
        .side-link i { font-size: 17px; }
        .side-overlay { display: none; position: fixed; inset: 0; z-index: 1030; background: rgba(0, 0, 0, .45); }

        /* Konten + topbar yang menempel di atas */
        .main { flex: 1; min-width: 0; height: 100%; overflow-y: auto; overflow-x: hidden; padding: 0 28px 28px; }
        .topbar { position: sticky; top: 0; z-index: 20; display: flex; align-items: center; flex-wrap: wrap; gap: 12px; padding: 20px 0 14px; background: var(--bg); }
        .topbar h1 { margin: 0; font-size: 27px; font-weight: 600; }
        .menu-btn { display: none; width: 46px; height: 46px; border: 0; border-radius: 12px; background: #fff; font-size: 24px; align-items: center; justify-content: center; }
        .search-box { margin-left: auto; display: flex; align-items: center; gap: 10px; width: 340px; max-width: 100%; height: 46px; padding: 0 14px; border-radius: 12px; background: #fff; color: #9a9a94; }
        .search-box input { flex: 1; border: 0; outline: 0; background: transparent; font: inherit; color: #161616; min-width: 0; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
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

        @media (max-width: 991px) {
            .topbar h1 { flex: 1 1 0; min-width: 0; font-size: 22px; line-height: 1.2; }
            .topbar-right { margin-left: 0; flex-shrink: 0; }
            .side { position: fixed; z-index: 1040; top: 0; left: 0; bottom: 0; width: 256px; transform: translateX(-100%); transition: transform .25s ease; }
            body.menu-open .side { transform: none; }
            body.menu-open .side-overlay { display: block; }
            .menu-btn { display: inline-flex; }
            .main { padding: 0 16px 20px; }
            .topbar h1 { font-size: 22px; }
            .topbar-right { margin-left: auto; }
            .search-box { order: 5; flex: 1 1 100%; width: 100%; margin-left: 0; }
            .user-chip .lh-sm { display: none; }
            .user-chip { padding: 6px; }
        }
                .btn { white-space: nowrap; }

        /* Tablet: tabel boleh digeser ke samping */
        @media (min-width: 768px) and (max-width: 991px) {
            .card:has(.table) { overflow-x: auto; }
            .card .table { min-width: 640px; }
        }

        /* HP: setiap baris tabel menjadi satu kartu */
        @media (max-width: 767px) {
            .card .table.tabel-kartu, .card .table.tabel-kartu tbody,
            .card .table.tabel-kartu tr, .card .table.tabel-kartu td { display: block; width: 100%; }
            .card .table.tabel-kartu thead { display: none; }
            .card .table.tabel-kartu tr { padding: 12px 14px; border-bottom: 1px solid var(--line); }
            .card .table.tabel-kartu > tbody > tr > td {
                display: flex; justify-content: space-between; align-items: center; gap: 14px;
                padding: 5px 0; border: 0; box-shadow: none; background: transparent; text-align: right;
            }
            .card .table.tabel-kartu td::before { content: attr(data-label); flex-shrink: 0; color: var(--muted); font-size: 12.5px; text-align: left; }
            .card .table.tabel-kartu td[colspan] { display: block; text-align: center; }
            .card .table.tabel-kartu td[data-label="Aksi"] { justify-content: flex-start; flex-wrap: wrap; gap: 6px; padding-top: 10px; }
            .card .table.tabel-kartu td[data-label="Aksi"]::before { display: none; }
        }

        /* HP kecil: topbar dipadatkan supaya satu baris */
        @media (max-width: 575px) {
            .topbar { gap: 8px; }
            .topbar h1 { font-size: 20px; }
            .menu-btn, .bell { width: 42px; height: 42px; }
            .topbar-right { gap: 8px; }
            .user-chip { padding: 0; background: transparent; }
        }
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
    <div class="side-overlay" id="overlay"></div>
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
            <button type="button" class="menu-btn" id="menuBtn" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1>@yield('title')</h1>

            <form class="search-box" method="GET" action="{{ Route::has('mesin.index') ? route('mesin.index') : '#' }}">
                <i class="bi bi-search"></i>
                <input type="text" name="q" placeholder="Cari mesin (kode atau nama)...">
            </form>

            <div class="topbar-right">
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
<script>
    document.getElementById('menuBtn').addEventListener('click', () => document.body.classList.toggle('menu-open'));
    document.getElementById('overlay').addEventListener('click', () => document.body.classList.remove('menu-open'));

    /* Tabel modul: beri label tiap sel dari judul kolom, dipakai tampilan kartu di HP */
    document.querySelectorAll('.card .table').forEach(t => {
        const judul = [...t.querySelectorAll('thead th')].map(th => th.textContent.trim());
        if (!judul.length) return;
        t.classList.add('tabel-kartu');
        t.querySelectorAll('tbody tr').forEach(tr => [...tr.children].forEach((td, i) => {
            if (judul[i] !== undefined) td.dataset.label = judul[i];
        }));
    });
</script>
@stack('scripts')
</body>
</html>