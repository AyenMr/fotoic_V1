<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Cetak Permohonan FotoIC JPN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11px;
            color: #212529;
            background: #e9ecef;
            margin: 0;
            padding: 0;
        }
        .page-container {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 4px;
            box-sizing: border-box;
        }
        .page-break {
            page-break-after: always;
        }
        
        /* HEADER STYLE */
        .doc-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .doc-title {
            font-size: 16px;
            font-weight: 800;
            color: #0d6efd;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* SECTION BOXES */
        .info-section {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .section-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 11px;
            color: #495057;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .section-body {
            padding: 10px 12px;
        }

        /* DATA GRID */
        .data-row {
            display: flex;
            border-bottom: 1px dashed #e9ecef;
            padding: 5px 0;
            align-items: center;
        }
        .data-row:last-child {
            border-bottom: none;
        }
        .data-label {
            width: 30%;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            font-size: 10px;
        }
        .data-value {
            width: 70%;
            font-weight: 600;
            color: #212529;
            font-size: 11px;
        }

        /* FAMILY MEMBERS TABLE */
        .family-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .family-table th {
            background: #edf2f7;
            padding: 5px 8px;
            font-size: 10px;
            text-transform: uppercase;
            color: #4a5568;
            border-bottom: 1px solid #cbd5e0;
        }
        .family-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10.5px;
            font-weight: 600;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .page-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- BAR CETAKAN DI SKRIN -->
    <div class="no-print p-3 bg-dark text-white text-center mb-4 sticky-top shadow">
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold px-4 me-2">
            <i class="bi bi-printer-fill me-1"></i> Cetak Sekarang
        </button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm px-4">
            <i class="bi bi-x-circle me-1"></i> Tutup
        </button>
    </div>

    @foreach($applications as $index => $app)
        <div class="page-container {{ !$loop->last ? 'page-break' : '' }}">
            
            <!-- HEADER DOKUMEN RASMI -->
            <div class="doc-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="doc-title">Borang Maklumat Permohonan FotoIC</div>
                    <small class="text-muted fw-semibold">Jabatan Pendaftaran Negara Malaysia</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary fs-6 px-3 py-2">NO. REF: {{ $app->reference_no }}</span>
                    <div class="text-muted extra-small mt-1" style="font-size: 9px;">Tarikh Mohon: {{ $app->created_at->format('d/m/Y h:i A') }}</div>
                </div>
            </div>

            <!-- 1. MAKLUMAT PEMOHON UTAMA -->
            <div class="info-section">
                <div class="section-header"><i class="bi bi-person-badge me-2 text-primary"></i>1. Maklumat Pemohon Utama</div>
                <div class="section-body">
                    <div class="data-row">
                        <div class="data-label">Nama Penuh Pemohon</div>
                        <div class="data-value text-uppercase">{{ $app->applicant_name }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">No. Kad Pengenalan</div>
                        <div class="data-value">{{ $app->applicant_ic }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">No. Telefon</div>
                        <div class="data-value">{{ $app->applicant_phone }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Jenis Permohonan</div>
                        <div class="data-value">
                            <span class="badge {{ $app->application_type === 'INDIVIDUAL' ? 'bg-info' : 'bg-warning text-dark' }}">
                                SIRI {{ $app->application_type }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. BUTIRAN FOTOIC (INDIVIDU / KELUARGA) -->
            <div class="info-section">
                <div class="section-header"><i class="bi bi-camera me-2 text-primary"></i>2. Maklumat Pemilik FotoIC</div>
                <div class="section-body">
                    @if($app->application_type === 'INDIVIDUAL')
                        <div class="data-row">
                            <div class="data-label">Nama Pemilik Foto</div>
                            <div class="data-value text-uppercase">{{ $app->target_name ?? $app->applicant_name }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-label">No. Kad Pengenalan</div>
                            <div class="data-value">{{ $app->target_ic ?? $app->applicant_ic }}</div>
                        </div>
                    @else
                        <table class="family-table">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Hubungan</th>
                                    <th style="width: 45%;">Nama Penuh</th>
                                    <th style="width: 30%;">No. KPT / MyKad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($app->familyMembers as $member)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">{{ $member->relationship }}</span></td>
                                        <td class="text-uppercase">{{ $member->full_name }}</td>
                                        <td>{{ $member->ic_number }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Tiada maklumat ahli keluarga direkodkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>

            <!-- 3. PENGHANTARAN & PENERIMA -->
            <div class="info-section">
                <div class="section-header"><i class="bi bi-truck me-2 text-primary"></i>3. Maklumat Kutipan / Penghantaran</div>
                <div class="section-body">
                    <div class="data-row">
                        <div class="data-label">Kaedah Serahan</div>
                        <div class="data-value">
                            @if($app->collection_type === 'HQ')
                                <span class="badge bg-success"><i class="bi bi-building me-1"></i> Kutipan HQ JPN Putrajaya</span>
                            @else
                                <span class="badge bg-primary"><i class="bi bi-box-seam me-1"></i> Penghantaran Pos</span>
                            @endif
                        </div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Nama Pengambil / Penerima</div>
                        <div class="data-value text-uppercase">{{ $app->collector_name ?? $app->applicant_name }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">No. KPT Penerima</div>
                        <div class="data-value">{{ $app->collector_ic ?? $app->applicant_ic }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">Emel Penerima</div>
                        <div class="data-value text-lowercase">{{ $app->collector_email ?? $app->applicant_email }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-label">No. Telefon Penerima</div>
                        <div class="data-value">{{ $app->collector_phone ?? $app->applicant_phone }}</div>
                    </div>

                    @if($app->collection_type !== 'HQ')
                        <div class="data-row">
                            <div class="data-label">Alamat Penghantaran</div>
                            <div class="data-value text-uppercase">
                                {!! nl2br(e($app->shipping_address)) !!}<br>
                                {{ $app->postcode }} {{ $app->state }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 4. CATATAN / AKUAN -->
            <div class="info-section">
                <div class="section-header"><i class="bi bi-pencil-square me-2 text-primary"></i>4. Catatan / Kegunaan Pejabat</div>
                <div class="section-body" style="min-height: 40px;">
                    <span class="text-muted small">Status Bayaran / Pengesahan Semasa: <strong>{{ $app->status }}</strong></span>
                </div>
            </div>

            <!-- FOOTER DOKUMEN -->
            <div class="text-center text-muted extra-small mt-4 pt-3 border-top" style="font-size: 9px;">
                <em>Dokumen ini dicetak secara komputer untuk kegunaan urusetia FotoIC Jabatan Pendaftaran Negara Malaysia. Tarikh Cetakan: {{ date('d/m/Y h:i A') }}</em>
            </div>

        </div>
    @endforeach

</body>
</html>