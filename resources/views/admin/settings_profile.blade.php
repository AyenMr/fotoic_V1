@extends('admin.layout')

@section('content')
<!-- HEADER BERSAMA BREADCRUMB & BUTANG KEMBALI -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">Profil & Katalaluan Saya</h4>
        <small class="text-muted">Tetapan / Profil Saya</small>
    </div>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Tetapan
    </a>
</div>

<div class="row g-4">
    <!-- KAD RINGKASAN PROFIL SISI (LEFT CARD) -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 text-center p-4 h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border border-2 border-primary mb-3 shadow-sm" style="width: 80px; height: 80px; font-size: 28px;">
                    {{ strtoupper(substr($admin->name, 0, 2)) }}
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $admin->name }}</h5>
                <p class="text-muted small mb-3">{{ $admin->email }}</p>

                @if($admin->role === 'super_admin')
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-semibold">
                        <i class="bi bi-shield-lock-fill me-1"></i> Super Admin
                    </span>
                @else
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2 rounded-pill fw-semibold">
                        <i class="bi bi-person-badge-fill me-1"></i> Admin
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- BORANG KEMASKINI PROFIL (RIGHT FORM) -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-person-lines-fill text-primary fs-5"></i>
                <h6 class="fw-bold m-0 text-dark">Kemaskini Maklumat Profil & Katalaluan</h6>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show small mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.settings.profile.update') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Nama Penuh</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Emel Rasmi JPN</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" value="{{ $admin->email }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-secondary">Peranan Sistem</label>
                        <input type="text" class="form-control bg-light" value="{{ $admin->role === 'super_admin' ? 'Super Admin (Akses Penuh)' : 'Admin' }}" readonly>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-key me-2 text-warning"></i>Tukar Katalaluan</h6>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-secondary">Katalaluan Baharu <span class="text-muted fw-normal">(Biarkan kosong jika tiada perubahan)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="text-end border-top pt-3">
                        <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection