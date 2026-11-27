@extends('admin.layout')

@section('content')
<!-- HEADER BERSAMA BREADCRUMB & BUTANG KEMBALI -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold m-0 text-dark">Tetapan Yuran & Cas Pos</h4>
        <small class="text-muted">Tetapan / Konfigurasi Yuran</small>
    </div>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Tetapan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center gap-2">
        <i class="bi bi-sliders text-warning fs-5"></i>
        <h6 class="fw-bold m-0 text-dark">Konfigurasi Kadar Cas & Kurier Sistem</h6>
    </div>
    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.settings.fees.update') }}" method="POST">
    @csrf
    
    <!-- BAHAGIAN 1: YURAN PERMOHONAN -->
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-receipt me-2 text-primary"></i>Kadar Yuran Permohonan</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small text-secondary">Yuran Permohonan Individu</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold text-muted">RM</span>
                    <input type="number" step="0.01" name="fee_individual" class="form-control fw-bold text-dark" value="{{ $settings['fee_individual'] ?? '10.00' }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small text-secondary">Yuran Permohonan Keluarga</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold text-muted">RM</span>
                    <input type="number" step="0.01" name="fee_family" class="form-control fw-bold text-dark" value="{{ $settings['fee_family'] ?? '30.00' }}" required>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <!-- BAHAGIAN 2: CAS KURIER POS -->
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-truck me-2 text-success"></i>Cas Penghantaran Pos Kurier</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold small text-secondary">Cas Pos Semenanjung Malaysia</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold text-muted">RM</span>
                    <input type="number" step="0.01" name="postage_peninsula" class="form-control fw-bold text-dark" value="{{ $settings['postage_peninsula'] ?? '10.00' }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small text-secondary">Cas Pos Sabah & Sarawak</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold text-muted">RM</span>
                    <input type="number" step="0.01" name="postage_east" class="form-control fw-bold text-dark" value="{{ $settings['postage_east'] ?? '15.00' }}" required>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end border-top pt-3">
        <button type="submit" class="btn btn-warning fw-bold px-4 text-dark shadow-sm">
            <i class="bi bi-check2-circle me-1"></i> Kemaskini Kadar Yuran
        </button>
    </div>
</form>
    </div>
</div>
@endsection