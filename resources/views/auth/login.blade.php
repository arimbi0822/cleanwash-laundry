<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CleanWash Laundry</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f6f4ee;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border: 1px solid #ebe5d8;
            border-radius: 22px;
            box-shadow: 0 10px 32px rgba(20, 61, 61, 0.08);
            overflow: hidden;
        }
        .login-header {
            background-color: #143d3d;
            color: #ffffff;
            padding: 28px 24px;
            text-align: center;
        }
        .login-body {
            padding: 28px;
        }
        .btn-primary {
            background-color: #1a4f4f;
            border-color: #1a4f4f;
            border-radius: 8px;
            padding: 9px 16px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #123d3d;
            border-color: #123d3d;
        }
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="d-inline-flex align-items-center justify-content-center text-white rounded-circle mb-2" style="width: 50px; height: 50px; background-color: #0d9488;">
            <i class="bi bi-water fs-3" style="color: #99f6e4;"></i>
        </div>
        <h4 class="fw-bold mb-0">CleanWash Laundry</h4>
        <small class="text-white-50" style="font-size: 13px;">Sistem Informasi Pengelolaan Laundry</small>
    </div>

    <div class="login-body">
        @if (session('info'))
            <div class="alert alert-info py-2 small mb-3">
                <i class="bi bi-info-circle me-1"></i> {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                    <input type="text" name="email" id="emailInput" class="form-control" value="{{ old('email') }}" placeholder="Masukkan username" required autofocus>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 11.5px;">Masuk sebagai: admin, kasir, produksi, atau kurir</small>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password" required>
                    <button type="button" class="btn btn-outline-secondary" id="togglePasswordBtn" onclick="togglePasswordVisibility()" title="Lihat / Sembunyikan Password" style="border-color: #dee2e6;">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember" checked>
                <label class="form-check-label small text-muted" for="remember">Ingat Sesi Saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
            </button>
        </form>

        <div class="text-center mt-3 pt-2 border-top" style="border-color: #ede5d5 !important;">
            <a href="{{ route('beranda') }}" class="text-muted small text-decoration-none fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Pelanggan
            </a>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('togglePasswordIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
</body>
</html>
