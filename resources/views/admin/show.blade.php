@extends('admin.layout')

@section('content')
<!-- BREADCRUMB & HEADER (DISEMBUNYIKAN BILA PRINT) -->
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <h4 class="fw-bold mb-1">Butiran Permohonan <span class="text-primary">#{{ $application->reference_no }}</span></h4>
        <small class="text-muted">Senarai Permohonan / Butiran / {{ $application->reference_no }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.applications') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button onclick="window.print()" class="btn btn-danger btn-sm fw-bold"><i class="bi bi-file-earmark-pdf"></i> Muat Turun PDF</button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 no-print" role="role">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- HEADER RASMI JPN (HANYA MUNCUL APABILA DICETAK/PDF) -->
<div class="print-only mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom border-2 border-dark pb-3">
        <div>
            <h3 class="fw-bold m-0 text-dark">JABATAN PENDAFTARAN NEGARA MALAYSIA</h3>
            <p class="m-0 text-secondary fw-semibold">SLIP BUTIRAN PERMOHONAN FOTOIC KENANGAN TERINDAH</p>
        </div>
        <div class="text-end">
            <span class="small text-muted d-block">NO. RUJUKAN:</span>
            <span class="fs-5 fw-bold text-dark">{{ $application->reference_no }}</span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- LAJUR KIRI: MAKLUMAT PERMOHONAN (UTAMA CETAKAN) -->
    <div class="col-lg-8 col-12 print-full-width">
        
        <!-- 1. MAKLUMAT PERMOHONAN -->
        <div class="card stat-card mb-4 border-top border-3 border-primary">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-primary mb-0"><i class="bi bi-person-vcard me-2"></i>Maklumat Permohonan</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-borderless mb-0">
                    <tbody>
                        <tr><td width="30%" class="text-muted ps-3">No. Rujukan</td><td class="fw-bold text-dark">{{ $application->reference_no }}</td></tr>
                        <tr><td class="text-muted ps-3">Siri / Jenis</td><td><span class="badge {{ $application->application_type == 'INDIVIDUAL' ? 'bg-info text-dark' : 'bg-warning text-dark' }}">{{ $application->application_type }}</span></td></tr>
                        <tr><td class="text-muted ps-3">Nama Pemohon</td><td class="fw-bold">{{ $application->applicant_name }}</td></tr>
                        <tr><td class="text-muted ps-3">No. KPT Pemohon</td><td>{{ $application->applicant_ic }}</td></tr>
                        <tr><td class="text-muted ps-3">Emel Pemohon</td><td>{{ $application->applicant_email }}</td></tr>
                        <tr><td class="text-muted ps-3">Telefon Pemohon</td><td>{{ $application->applicant_phone }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. SENARAI SUBJEK / PEMILIK FOTO / AHLI KELUARGA -->
        <div class="card stat-card mb-4 border-top border-3 border-warning">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-warning text-dark mb-0"><i class="bi bi-people me-2"></i>Senarai Subjek / Pemilik Foto</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="8%" class="ps-3">#</th>
                            <th>No. KPT</th>
                            <th>Nama Penuh</th>
                            <th>Hubungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($application->application_type == 'INDIVIDUAL')
                            <tr>
                                <td class="ps-3">1</td>
                                <td>{{ $application->target_ic ?? $application->applicant_ic }}</td>
                                <td class="fw-bold">{{ $application->target_name ?? $application->applicant_name }}</td>
                                <td><span class="badge bg-secondary">PEMILIK FOTO</span></td>
                            </tr>
                        @else
                            @forelse($application->familyMembers as $index => $member)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td>{{ $member->ic_number }}</td>
                                    <td class="fw-bold">{{ $member->full_name }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $member->relationship }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-3 text-muted">Tiada ahli keluarga berdaftar.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. MAKLUMAT PENGHANTARAN / KUTIPAN -->
        <div class="card stat-card mb-4 border-top border-3 border-success">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-success mb-0"><i class="bi bi-truck me-2"></i>Maklumat Penghantaran</h6>
            </div>
            <div class="card-body p-3">
                <div class="mb-3">
                    <strong>Jenis:</strong> 
                    <span class="fs-6 fw-semibold text-dark">
                        @if($application->collection_type == 'HQ')
                            Kutipan Sendiri di HQ JPN
                        @else
                            Pos
                        @endif
                    </span>
                </div>
                <hr class="my-2">

                <!-- MAKLUMAT PENGUTIP (COLLECTOR) -->
                <div class="mb-3">
                    <h6 class="fw-bold text-dark small mb-2">Maklumat Pengutup (Collector):</h6>
                    <div class="row g-2 text-sm">
                        <div class="col-md-3 text-muted">Nama</div>
                        <div class="col-md-9 fw-bold text-dark">{{ $application->applicant_name }}</div>
                        
                        <div class="col-md-3 text-muted">No. KPT</div>
                        <div class="col-md-9 fw-bold text-dark">{{ $application->applicant_ic }}</div>
                        
                        <div class="col-md-3 text-muted">Emel</div>
                        <div class="col-md-9 fw-bold text-dark">{{ $application->applicant_email }}</div>
                        
                        <div class="col-md-3 text-muted">No. Telefon</div>
                        <div class="col-md-9 fw-bold text-dark">{{ $application->applicant_phone }}</div>
                    </div>
                </div>

                <!-- ALAMAT PENGHANTARAN (JIKA POS) -->
                @if($application->collection_type != 'HQ')
                    <hr class="my-2">
                    <div>
                        <h6 class="fw-bold text-dark small mb-1">Alamat Penghantaran:</h6>
                        <div class="fw-semibold text-dark bg-light p-2 rounded border">
                            {{ $application->shipping_address }}<br>
                            {{ $application->postcode }}<br>
                            {{ $application->state }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- 4. RINGKASAN BAYARAN (MUNCUL DALAM CETAKAN) -->
        <div class="card stat-card mb-4 border-top border-3 border-danger">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-danger mb-0"><i class="bi bi-cash-stack me-2"></i>Perincian Bayaran</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Harga Permohonan</span>
                        <span>RM {{ number_format($application->base_price, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Cas Penghantaran</span>
                        <span>RM {{ number_format($application->shipping_fee, 2) }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between fw-bold bg-light">
                        <span>JUMLAH KESELURUHAN</span>
                        <span class="text-danger">RM {{ number_format($application->total_amount, 2) }}</span>
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <!-- LAJUR KANAN: KONTROL ADMIN (DISEMBUNYIKAN SEPENUHNYA BILA PRINT) -->
    <div class="col-lg-4 col-12 no-print">
        
        <form action="{{ route('admin.updateStatus', $application->id) }}" method="POST">
            @csrf
            
            <!-- KAD STATUS PERMOHONAN -->
            <div class="card stat-card mb-4 border-top border-3 border-dark">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-sliders me-2"></i>Status Permohonan</h6>
                    <span class="badge bg-success">{{ $application->status }}</span>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tukar Status Permohonan</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="PENDING_PAYMENT" {{ $application->status == 'PENDING_PAYMENT' ? 'selected' : '' }}>Menunggu Bayaran</option>
                            <option value="PAID" {{ $application->status == 'PAID' ? 'selected' : '' }}>Bayaran Disahkan</option>
                            <option value="PROCESSING" {{ $application->status == 'PROCESSING' ? 'selected' : '' }}>Dalam Proses Cetakan</option>
                            <option value="READY_FOR_COLLECTION" {{ $application->status == 'READY_FOR_COLLECTION' ? 'selected' : '' }}>Sedia Diambil HQ</option>
                            <option value="DISPATCHED" {{ $application->status == 'DISPATCHED' ? 'selected' : '' }}>Dah Dipos</option>
                            <option value="COMPLETED" {{ $application->status == 'COMPLETED' ? 'selected' : '' }}>Selesai</option>
                            <option value="REJECTED" {{ $application->status == 'REJECTED' ? 'selected' : '' }}>Ditolak / Batal</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold small">No. Penjejakan Kurier (Tracking)</label>
                        <input type="text" name="tracking_number" class="form-control form-control-sm" value="{{ $application->tracking_number }}" placeholder="Contoh: MY123456789">
                    </div>
                </div>
            </div>

            <!-- PASUKAN SEMAKAN MAKLUMAT -->
            <div class="card stat-card mb-4 border-top border-3 border-secondary">
                <div class="card-header bg-white py-2">
                    <h6 class="fw-bold text-dark mb-0 small">Pasukan Semakan Maklumat</h6>
                </div>
                <div class="card-body p-3 small">
                    <div class="mb-2">
                        <label class="text-muted d-block fw-semibold mb-1">Pegawai Penyelia:</label>
                        <select name="supervisor_officer" class="form-select form-select-sm">
                            <option value="">-- Belum Ditetapkan --</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer }}" {{ $application->supervisor_officer == $officer ? 'selected' : '' }}>{{ $officer }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-muted d-block fw-semibold mb-1">Pegawai Petugas:</label>
                        <select name="verification_officer" class="form-select form-select-sm">
                            <option value="">-- Belum Ditetapkan --</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer }}" {{ ($application->verification_officer == $officer || (!$application->verification_officer && session('admin_name') == $officer)) ? 'selected' : '' }}>{{ $officer }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- PASUKAN PENGHANTARAN -->
            <div class="card stat-card mb-4 border-top border-3 border-info">
                <div class="card-header bg-white py-2">
                    <h6 class="fw-bold text-dark mb-0 small">Pasukan Penghantaran</h6>
                </div>
                <div class="card-body p-3 small">
                    <div class="mb-2">
                        <label class="text-muted d-block fw-semibold mb-1">Pegawai Proses / Pos:</label>
                        <select name="dispatch_officer" class="form-select form-select-sm">
                            <option value="">-- Belum Ditetapkan --</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer }}" {{ $application->dispatch_officer == $officer ? 'selected' : '' }}>{{ $officer }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-md w-100 fw-bold shadow-sm mb-4"><i class="bi bi-save me-1"></i> Simpan Semua Perubahan</button>

        </form>

    </div>
</div>

<!-- FORMATTING STYLES KHAS BILA DIPRINT KE PDF -->
<style>
    .print-only { display: none; }

    @media print {
        /* Disembunyikan semua elemen navigasi admin */
        .sidebar, .top-navbar, .no-print { display: none !important; }
        
        /* Memperbesar kawasan kandungan cetakan ke saiz penuh kertas A4 */
        .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
        .print-full-width { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
        
        /* Paparkan Header Rasmi JPN */
        .print-only { display: block !important; }
        
        body { background-color: #fff !important; font-size: 11pt; color: #000 !important; }
        .card { border: 1px solid #ccc !important; box-shadow: none !important; margin-bottom: 15px !important; }
        .card-header { background-color: #f8f9fa !important; border-bottom: 1px solid #ccc !important; }
        .badge { border: 1px solid #000 !important; color: #000 !important; background: transparent !important; }
    }
</style>
@endsection