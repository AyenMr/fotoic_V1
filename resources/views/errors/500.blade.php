<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Ralat Pelayan Sistem | FotoIC JPN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .error-card { max-width: 500px; width: 100%; border-radius: 12px; }
        .error-code { font-size: 5rem; font-weight: 800; color: #fd7e14; line-height: 1; }
    </style>
</head>
<body>

<div class="container text-center p-3">
    <div class="card shadow-sm border-0 error-card mx-auto p-4 p-md-5">
        <div class="card-body">
            <div class="mb-3">
                <i class="bi bi-gear-wide-connected text-warning display-1"></i>
            </div>
            <div class="error-code mb-2">500</div>
            <h4 class="fw-bold text-dark mb-2">Masalah Tekni-kal / Ralat Pelayan</h4>
            <p class="text-muted small mb-4">
                Sistem sedang mengalami gangguan teknikal sementara. Pasukan jurutera kami sedang menangani isu ini. Sila cuba lagi sebentar lagi.
            </p>
            <div class="d-grid gap-2">
                <a href="{{ route('status.check') }}" class="btn btn-primary btn-lg fw-bold shadow-sm">
                    <i class="bi bi-house-door-fill me-1"></i> Kembali ke Laman Utama
                </a>
            </div>
        </div>
    </div>
    <div class="text-muted extra-small mt-4" style="font-size: 0.8rem;">
        &copy; 2026 Jabatan Pendaftaran Negara Malaysia
    </div>
</div>

</body>
</html>