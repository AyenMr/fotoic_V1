@extends('admin.layout')

@section('content')
<style>
    .kpi-card {
        padding: 1.4rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.08);
    }
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
    }
    .pill-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .table-clean thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-clean tbody td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-clean tbody tr:last-child td {
        border-bottom: none;
    }
    .table-clean tbody tr:hover {
        background-color: #f8fafc;
    }
</style>

<!-- HEADER -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Papan Pemuka Utama</h3>
        <p class="text-muted small mb-0">Selamat datang kembali, <strong>{{ session('admin_name') }}</strong>. Berikut ialah ringkasan operasi FotoIC terkini.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.applications') }}" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-list-check"></i> Urus Permohonan
        </a>
    </div>
</div>

<!-- 4 KAD KPI -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ui-card kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Permohonan Baru</span>
                    <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($newApplications) }}</h2>
                </div>
                <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <span class="pill-badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Menunggu Bayaran
            </span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ui-card kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Sedang Diproses</span>
                    <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($processingApplications) }}</h2>
                </div>
                <div class="kpi-icon" style="background: #e0f2fe; color: #0284c7;">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>
            </div>
            <span class="pill-badge" style="background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd;">
                <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Semakan & Cetakan
            </span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ui-card kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Permohonan Selesai</span>
                    <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($completedApplications) }}</h2>
                </div>
                <div class="kpi-icon" style="background: #d1fae5; color: #059669;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <span class="pill-badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Sedia / Dihantar
            </span>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="ui-card kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Jumlah Permohonan</span>
                    <h2 class="fw-extrabold mb-0 text-dark">{{ number_format($totalApplications) }}</h2>
                </div>
                <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                    <i class="bi bi-stack"></i>
                </div>
            </div>
            <span class="pill-badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                <i class="bi bi-circle-fill" style="font-size: 6px;"></i> Keseluruhan Rekod
            </span>
        </div>
    </div>
</div>

<!-- CARTA ANALITIK -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="ui-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold text-dark mb-0">Permohonan Harian (7 Hari Terakhir)</h6>
                    <small class="text-muted">Jumlah pendaftaran masuk mengikut tarikh</small>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2">Mingguan</span>
            </div>
            <div style="position: relative; height: 270px;">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ui-card p-4 h-100">
            <div class="mb-3">
                <h6 class="fw-bold text-dark mb-0">Taburan Status Permohonan</h6>
                <small class="text-muted">Peratusan mengikut peringkat proses</small>
            </div>
            <div style="position: relative; height: 270px;" class="d-flex align-items-center justify-content-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- JADUAL PERMOHONAN TERKINI -->
<div class="ui-card overflow-hidden mb-4">
    <div class="px-4 py-3 bg-white border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0">Permohonan Terkini</h6>
            <small class="text-muted">Klik pada ID Permohonan untuk menyemak butiran lengkap</small>
        </div>
        <a href="{{ route('admin.applications') }}" class="btn btn-light border btn-sm rounded-3 fw-semibold px-3">
            Semua Rekod <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-clean mb-0">
            <thead>
                <tr>
                    <th>ID Permohonan</th>
                    <th>Nama Pemohon</th>
                    <th>Status</th>
                    <th>Jenis Siri</th>
                    <th>Tarikh Mohon</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentApplications as $app)
                <tr>
                    <td>
                        <a href="{{ route('admin.applications.show', $app->id) }}" class="font-mono fw-semibold text-primary text-decoration-none">
                            {{ $app->reference_no }}
                        </a>
                    </td>
                    <td class="fw-semibold text-dark">{{ $app->applicant_name }}</td>
                    <td>
                        @if($app->status == 'PENDING_PAYMENT')
                            <span class="pill-badge" style="background: #fef3c7; color: #b45309;">Baru</span>
                        @elseif(in_array($app->status, ['PAID', 'PROCESSING']))
                            <span class="pill-badge" style="background: #e0f2fe; color: #0369a1;">Diproses</span>
                        @else
                            <span class="pill-badge" style="background: #d1fae5; color: #047857;">Selesai</span>
                        @endif
                    </td>
                    <td class="text-secondary small fw-medium">
                        {{ $app->application_type == 'INDIVIDUAL' ? 'Individu' : 'Keluarga' }}
                    </td>
                    <td class="text-muted small">{{ $app->created_at->format('d/m/Y h:i A') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-light border rounded-3 px-3 fw-semibold">
                            Semak
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tiada rekod permohonan terkini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- JADUAL JEJAK AUDIT PENTADBIR -->
<div class="ui-card overflow-hidden">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="background: #0f172a; color: #fff;">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-shield-check text-info fs-5"></i>
            <div>
                <h6 class="m-0 fw-bold">Jejak Audit Pentadbir (Admin Audit Logs)</h6>
                <small class="text-white-50" style="font-size: 0.75rem;">Rekod aktiviti dan perubahan status sistem</small>
            </div>
        </div>
        <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-2 fw-normal">10 Rekod Terkini</span>
    </div>
    <div class="table-responsive">
        <table class="table table-clean mb-0 small">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Masa & Tarikh</th>
                    <th>Pegawai / Admin</th>
                    <th>No. Rujukan</th>
                    <th>Butiran Aktiviti Log</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $index => $log)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                        <td class="text-nowrap text-muted">{{ $log->created_at->format('d/m/Y h:i A') }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">
                                {{ $log->user_name }}
                            </span>
                        </td>
                        <td><span class="font-mono fw-semibold text-dark">{{ $log->reference_no }}</span></td>
                        <td class="text-secondary">{{ $log->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tiada sebarang rekod log audit tersimpan buat masa ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{ 
                label: 'Permohonan', 
                data: {!! json_encode($chartData) !!}, 
                backgroundColor: '#2563eb',
                hoverBackgroundColor: '#1d4ed8',
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748b' } },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#f1f5f9' },
                    ticks: { stepSize: 1, color: '#64748b' }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Baru', 'Diproses', 'Selesai'],
            datasets: [{ 
                data: [{{ $newApplications }}, {{ $processingApplications }}, {{ $completedApplications }}], 
                backgroundColor: ['#f59e0b', '#0ea5e9', '#10b981'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 18, font: { size: 12, weight: '600' } }
                }
            }
        }
    });
</script>
@endpush
@endsection