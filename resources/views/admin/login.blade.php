<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk Pentadbir | Portal FotoIC JPN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-wrapper {
            max-width: 920px;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            background: #ffffff;
        }
        /* PANEL KIRI (BRANDING & INFO JPN) */
        .brand-panel {
            background: linear-gradient(145deg, #0d47a1 0%, #1565c0 55%, #002171 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .brand-panel::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }
        .brand-panel::after {
            content: "";
            position: absolute;
            bottom: -70px;
            left: -40px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 214, 0, 0.08);
        }
        .logo-badge {
            background: #ffffff;
            padding: 12px 18px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.85rem;
        }
        /* INPUT STYLES */
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
        .btn-login {
            background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
            border: none;
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="row g-0">
        
        <!-- BAHAGIAN KIRI: LOGO & IDENTITI JPN -->
        <div class="col-lg-5 brand-panel p-4 p-md-5 d-flex flex-column justify-content-between">
            <div class="position-relative z-1">
                <div class="logo-badge mb-4">
                    <img src="{{ asset('images/jpn.png') }}" alt="Logo Rasmi JPN" style="height: 62px; width: auto;">
                </div>
                <span class="badge bg-warning text-dark fw-bold mb-2 px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">PORTAL PENTADBIRAN</span>
                <h3 class="fw-bold mb-2">Sistem Pengurusan FotoIC</h3>
                <p class="text-white-50 small mb-4">
                    Jabatan Pendaftaran Negara Malaysia. Platform bersepadu bagi semakan permohonan, pengesahan rekod, dan pengurusan penghantaran.
                </p>
            </div>

            <div class="position-relative z-1 d-flex flex-column gap-2 mt-3">
                <div class="feature-item d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check text-warning fs-5"></i>
                    <span>Kawalan Akses Berasaskan Peranan</span>
                </div>
                <div class="feature-item d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-warning fs-5"></i>
                    <span>Rekod Jejak Audit Automatik</span>
                </div>
            </div>
        </div>

        <!-- BAHAGIAN KANAN: BORANG LOG MASUK -->
        <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark m-0">Selamat Kembali</h4>
                    <small class="text-muted">Sila log masuk menggunakan akaun rasmi pentadbir</small>
                </div>
                <a href="{{ route('status.check') }}" class="btn btn-light btn-sm border text-secondary fw-semibold" title="Kembali ke Portal Awam">
                    <i class="bi bi-house-door me-1"></i> Portal Awam
                </a>
            </div>

            <!-- NOTIFIKASI BERJAYA / RALAT -->
            @if(session('success'))
                <div class="alert alert-success border-0 bg-success-subtle text-success small py-2 px-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger small py-2 px-3 d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger small py-2 px-3 mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- BORANG -->
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small text-secondary">Alamat Emel Pentadbir</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 ps-1" placeholder="nama@jpn.gov.my" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small text-secondary">Katalaluan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control border-start-0 border-end-0 ps-1" placeholder="Masukkan katalaluan" required>
                        <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePassword()" title="Lihat / Sembunyi Katalaluan">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 py-2 fw-bold shadow-sm">
                    Log Masuk Portal <i class="bi bi-arrow-right-circle ms-1"></i>
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <small class="text-muted" style="font-size: 0.78rem;">
                    &copy; 2026 <strong>Jabatan Pendaftaran Negara Malaysia</strong>. Hak cipta terpelihara.
                </small>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('toggleIcon');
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