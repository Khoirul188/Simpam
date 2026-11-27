<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIMPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background: #12263f; } </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow border-0" style="width: 100%; max-width: 400px;">
        <div class="card-body p-4">
            <h4 class="mb-1">SIMPAM</h4>
            <p class="text-muted small mb-4">Sistem Informasi Pemeliharaan Mesin Pabrik</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-field name="email" label="Email" type="email" autofocus />
                <x-field name="password" label="Password" type="password" />

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button class="btn btn-primary w-100">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>