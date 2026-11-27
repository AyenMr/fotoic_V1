@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold m-0">Tetapan Sistem</h4>
    <small class="text-muted">Home / Tetapan</small>
</div>

<div class="row g-3">
    <!-- MODUL 1: PENGURUSAN PENGGUNA & AKSES -->
    <div class="col-md-6 col-lg-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon bg-primary text-white rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                        <span class="badge bg-light text-primary border fw-semibold">{{ $totalAdmins }} Akaun</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Pengurusan Pengguna & Akses</h5>
                    <p class="text-muted small mb-3">
                        Uruskan akaun pegawai JPN, kemaskini peranan (*Super Admin*, *Admin*), dan kawal hak akses sistem.
                    </p>
                </div>
                <div>
                    <a href="{{ route('admin.settings.users') }}" class="btn btn-outline-primary btn-sm w-100 fw-bold">
                        Urus Pengguna <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODUL 2: TETAPAN PROFIL DIRI (SEMUA BOLEH AKSES) -->
    <div class="col-md-6 col-lg-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon bg-info text-white rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-badge-fill fs-3"></i>
                        </div>
                        <span class="badge bg-light text-info border fw-semibold">Profil Saya</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Profil & Katalaluan</h5>
                    <p class="text-muted small mb-3">
                        Kemaskini maklumat diri anda, alamat emel rasmi, serta tukar katalaluan akaun pentadbir semasa secara selamat.
                    </p>
                </div>
                <div>
                    <a href="{{ route('admin.settings.profile') }}" class="btn btn-outline-info btn-sm w-100 fw-bold">
                        Kemaskini Profil <i class="bi bi-pencil-square ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODUL 3: TETAPAN YURAN & CAS POS (HANYA SUPER ADMIN) -->
    <div class="col-md-6 col-lg-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="stat-icon bg-warning text-white rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-sliders fs-3"></i>
                        </div>
                        <span class="badge bg-light text-warning border fw-semibold">Konfigurasi</span>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Tetapan Yuran & Cas Pos</h5>
                    <p class="text-muted small mb-3">
                        Mengawal kadar cas permohonan FotoIC (Individu vs Keluarga) dan tetapan cas kurier untuk penghantaran pos.
                    </p>
                </div>
                <div>
                    @if(session('admin_role') === 'super_admin')
                        <a href="{{ route('admin.settings.fees') }}" class="btn btn-outline-warning btn-sm w-100 fw-bold text-dark">
                            Urus Yuran & Pos <i class="bi bi-gear-fill ms-1"></i>
                        </a>
                    @else
                        <button class="btn btn-outline-secondary btn-sm w-100 fw-bold" disabled>
                            Akses Terhad <i class="bi bi-lock-fill ms-1"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection