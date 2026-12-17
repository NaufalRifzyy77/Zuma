<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Sistem Inventaris Toko Sembako</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="clean-card p-4 p-md-5" style="width: 100%; max-width: 420px;">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom: 1px solid var(--border-color);">
            <div class="brand-logo-box">
                <i class="bi bi-shop"></i>
            </div>
            <div>
                <h1 class="brand-title">Sistem Inventaris</h1>
                <p class="brand-subtitle">Toko Sembako</p>
            </div>
        </div>

        <h2 class="fs-5 fw-semibold mb-1">Masuk Admin Toko</h2>
        <p class="text-secondary small mb-4" style="color: var(--secondary-text) !important;">
            Silakan masuk untuk mengelola inventaris barang dan kategori.
        </p>

        @if (session('success'))
            <div class="alert-clean alert-clean-success mb-3">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-clean alert-clean-danger mb-3">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label-clean">Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username', 'admin') }}"
                       class="form-control form-control-clean @error('username') is-invalid @enderror"
                       required
                       autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label-clean">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       value="admin123"
                       class="form-control form-control-clean @error('password') is-invalid @enderror"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-emerald w-100 justify-content-center py-2">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk ke Dashboard</span>
            </button>
        </form>
    </div>
</body>
</html>
