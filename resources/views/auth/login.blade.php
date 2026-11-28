<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIMPAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --lime: #c8f169; --lime-dark: #9bd12a; --ink: #0a0a0a; --muted: #8b8b85; --bg: #f3f3f1; }
        body { font-family: 'Figtree', system-ui, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: #161616; font-size: 14px; }

        .login { display: flex; min-height: 100vh; min-height: 100dvh; }

        /* Panel kiri */
        .hero { position: relative; overflow: hidden; flex: 0 0 46%; display: flex; flex-direction: column; justify-content: space-between;
            padding: 44px 52px; background: var(--ink); color: #fff; }
        .hero::before { content: ''; position: absolute; width: 520px; height: 520px; right: -190px; bottom: -190px; border-radius: 50%;
            background: radial-gradient(circle, rgba(200, 241, 105, .32), rgba(200, 241, 105, 0) 68%); }
        .hero::after { content: ''; position: absolute; width: 260px; height: 260px; left: -120px; top: 34%; border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .08); box-shadow: 0 0 0 46px rgba(255, 255, 255, .025); }
        .hero > * { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 20px; }
        .brand svg { width: 30px; height: 30px; }
        .hero h2 { margin: 0 0 14px; max-width: 440px; font-size: 34px; line-height: 1.18; font-weight: 600; letter-spacing: -.01em; }
        .hero h2 em { font-style: normal; color: var(--lime); }
        .hero p { max-width: 420px; margin: 0 0 30px; color: #a3a39d; font-size: 15px; line-height: 1.55; }
        .fitur { display: grid; gap: 12px; max-width: 440px; }
        .fitur div { display: flex; align-items: center; gap: 14px; padding: 12px 14px; border-radius: 14px; background: rgba(255, 255, 255, .06); color: #e6e6e1; }
        .fitur i { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 38px; height: 38px; border-radius: 10px;
            background: var(--lime); color: var(--ink); font-size: 18px; }
        .hero small { color: #6c6c67; }

        /* Panel kanan */
        .panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 32px 20px; }
        .kartu { width: 100%; max-width: 410px; padding: 34px 32px; border-radius: 20px; background: #fff; box-shadow: 0 18px 50px rgba(0, 0, 0, .07); }
        .kartu .brand-mini { display: none; align-items: center; gap: 10px; margin-bottom: 22px; font-weight: 700; font-size: 18px; }
        .kartu .brand-mini svg { width: 28px; height: 28px; }
        .kartu h1 { margin: 0 0 6px; font-size: 26px; font-weight: 600; }
        .kartu .sub { margin: 0 0 26px; color: var(--muted); }

        .form-label { font-weight: 500; font-size: 13px; color: #3c3c38; }
        .form-control { height: 48px; border-radius: 12px; border: 1px solid #e4e4df; background: #fafaf8; font-size: 14.5px; }
        .form-control:focus { background: #fff; border-color: var(--lime-dark); box-shadow: 0 0 0 .22rem rgba(200, 241, 105, .4); }
        .form-control.is-invalid { background-image: none; }
        .pw { position: relative; }
        .pw .form-control { padding-right: 46px; }
        .pw button { position: absolute; top: 0; right: 0; width: 46px; height: 48px; border: 0; background: none; color: #8b8b85; font-size: 17px; }
        .pw button:hover { color: var(--ink); }
        .form-check-input:checked { background-color: var(--ink); border-color: var(--ink); }
        .form-check-input:focus { border-color: var(--lime-dark); box-shadow: 0 0 0 .2rem rgba(200, 241, 105, .4); }

        .btn-masuk { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 50px; border: 0; border-radius: 12px;
            background: var(--ink); color: #fff; font-weight: 600; font-size: 15px; transition: background .15s; }
        .btn-masuk:hover { background: #262626; color: #fff; }
        .kartu .foot { margin: 22px 0 0; text-align: center; color: var(--muted); font-size: 12.5px; }

        @media (max-width: 991px) {
            .hero { display: none; }
            .kartu .brand-mini { display: flex; }
            .panel { background: var(--bg); }
        }
        @media (max-width: 480px) { .kartu { padding: 28px 22px; border-radius: 18px; } }
    </style>
</head>
<body>
<div class="login">
    <section class="hero">
        <div class="brand">
            <svg viewBox="0 0 24 24"><path d="M12 2l9 5v10l-9 5-9-5V7z" fill="#c8f169"/><path d="M12 8l5 3-5 3-5-3z" fill="#0a0a0a"/></svg>
            SIMPAM
        </div>

        <div>
            <h2>Pantau kondisi mesin, <em>jadwal</em>, dan perbaikan dalam satu tempat.</h2>
            <p>Sistem informasi pemeliharaan mesin pabrik untuk admin dan teknisi.</p>

            <div class="fitur">
                <div><i class="bi bi-gear"></i> Data mesin dan kondisi terkini</div>
                <div><i class="bi bi-calendar-check"></i> Jadwal perawatan terencana</div>
                <div><i class="bi bi-exclamation-triangle"></i> Laporan kerusakan dan riwayat perbaikan</div>
            </div>
        </div>

        <small>&copy; {{ date('Y') }} SIMPAM</small>
    </section>

    <section class="panel">
        <div class="kartu">
            <div class="brand-mini">
                <svg viewBox="0 0 24 24"><path d="M12 2l9 5v10l-9 5-9-5V7z" fill="#9bd12a"/><path d="M12 8l5 3-5 3-5-3z" fill="#0a0a0a"/></svg>
                SIMPAM
            </div>

            <h1>Selamat datang</h1>
            <p class="sub">Masuk dengan akun Anda untuk melanjutkan.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-field name="email" label="Email" type="email" placeholder="nama@email.com" autofocus />

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="pw">
                        <input id="password" type="password" name="password" placeholder="Masukkan password"
                            class="form-control @error('password') is-invalid @enderror">
                        <button type="button" id="lihat" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button class="btn-masuk">Masuk</button>
            </form>

            <p class="foot">Sistem Informasi Pemeliharaan Mesin Pabrik</p>
        </div>
    </section>
</div>

<script>
    document.getElementById('lihat').addEventListener('click', function () {
        const p = document.getElementById('password'), tampil = p.type === 'password';
        p.type = tampil ? 'text' : 'password';
        this.innerHTML = '<i class="bi bi-eye' + (tampil ? '-slash' : '') + '"></i>';
    });
</script>
</body>
</html>