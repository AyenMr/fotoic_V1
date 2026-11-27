<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Permohonan - FOTOIC JPN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .info-label { color: #6c757d; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
        .info-value { font-weight: 600; color: #212529; }
        .section-header { border-left: 4px solid #0d6efd; padding-left: 8px; font-weight: 700; color: #0d6efd; margin-bottom: 12px; }

        /* KEMASAN KHAS UNTUK MUAT TURUN PDF / PRINT */
        @media print {
            .no-print, .alert {
                display: none !important;
            }
            body {
                background-color: #fff !important;
                padding: 0 !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <!-- ALERT PENTING -->
            <div class="alert alert-success border-0 shadow-sm mb-4 no-print">
                <h5 class="alert-heading fw-bold mb-1">Permohonan Berjaya Dicipta!</h5>
                <p class="mb-0 small">Sila buat pembayaran mengikut jumlah di bawah dan e-melkan resit rasmi pembayaran untuk pengesahan pihak JPN.</p>
            </div>

            <div class="card shadow border-0 rounded-3 mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Ringkasan Permohonan</h5>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">{{ $application->reference_no }}</span>
                </div>
                <div class="card-body p-4">
                    
                    <!-- 1. BUTIRAN PEMOHON & PEMILIK FOTO -->
                    <div class="section-header">1. Butiran Pemohon</div>
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <span class="info-label d-block">Nama Pemohon (Pembayar)</span>
                                <span class="info-value text-dark fw-bold">{{ $application->applicant_name }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="info-label d-block">No. Kad Pengenalan</span>
                                <span class="info-value text-dark fw-bold">{{ $application->applicant_ic }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="info-label d-block">No. Telefon</span>
                                <span class="info-value text-dark fw-bold">{{ $application->applicant_phone }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="info-label d-block">Alamat Emel</span>
                                <span class="info-value text-dark fw-bold">{{ $application->applicant_email }}</span>
                            </div>

                            <!-- Jika Siri Individu & ada Pemilik Foto -->
                            @if($application->application_type === 'INDIVIDUAL' && $application->target_name)
                                <div class="col-12"><hr class="my-1 border-secondary-subtle"></div>
                                <div class="col-md-6">
                                    <span class="info-label d-block">Foto Dimohon Atas Nama</span>
                                    <span class="info-value text-dark fw-bold">{{ $application->target_name }}</span>
                                </div>
                                <div class="col-md-6">
                                    <span class="info-label d-block">No. IC Pemilik Foto</span>
                                    <span class="info-value text-dark fw-bold">{{ $application->target_ic }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 2. SENARAI AHLI KELUARGA (JIKA ADA) -->
                    @if($application->application_type === 'FAMILY' && $application->familyMembers->count() > 0)
                        <div class="section-header">2. Ahli Keluarga Berdaftar</div>
                        <table class="table table-sm table-bordered align-middle mb-4">
                            <thead class="table-secondary">
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Nama Penuh</th>
                                    <th>No. IC</th>
                                    <th>Hubungan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($application->familyMembers as $index => $member)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $member->full_name }}</td>
                                        <td>{{ $member->ic_number }}</td>
                                        <td>{{ $member->relationship }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <!-- 3. MOD PENGHANTARAN / KUTIPAN -->
                    <div class="section-header">3. Mod Penghantaran / Kutipan</div>
                    <div class="bg-light p-3 rounded mb-4">
                        <div class="row g-2">
                            <div class="col-md-12 mb-2">
                                <span class="info-label d-block mb-1">Kaedah Kutipan</span>
                                @if($application->collection_type === 'HQ')
                                    <span class="badge bg-success fs-6 px-3 py-2">Kutip di HQ JPN (Percuma)</span>
                                @elseif($application->collection_type === 'POST_SEMENANJUNG')
                                    <span class="badge bg-primary fs-6 px-3 py-2">Penghantaran Pos - Semenanjung</span>
                                @else
                                    <span class="badge bg-info text-dark fs-6 px-3 py-2">Penghantaran Pos - Sabah / Sarawak</span>
                                @endif
                            </div>

                            @if($application->collection_type !== 'HQ')
                                <div class="col-md-12 mt-2">
                                    <span class="info-label d-block">Alamat Pos Penuh</span>
                                    <div class="info-value text-dark fw-bold bg-white p-2 border rounded mt-1">
                                        {{ $application->shipping_address }}<br>
                                        {{ $application->postcode }}, {{ $application->state }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- 4. PERINCIAN BAYARAN -->
                    <div class="section-header">4. Perincian Bayaran</div>
                    <ul class="list-group mb-3 shadow-sm">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>Harga Permohonan (<strong>{{ $application->application_type }}</strong>)</span>
                            <span class="fw-bold">RM {{ number_format($application->base_price, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <span>Cas Penghantaran (Pos)</span>
                            <span class="fw-bold">RM {{ number_format($application->shipping_fee, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light fs-5">
                            <strong class="text-dark">JUMLAH KESELURUHAN</strong>
                            <strong class="text-danger fs-4">RM {{ number_format($application->total_amount, 2) }}</strong>
                        </li>
                    </ul>

                </div>
            </div>

            <!-- BAHAGIAN QR CODE & BUTTONS -->
            <div class="card shadow border-0 text-center p-4 rounded-3">
                <h5 class="fw-bold text-dark mb-2">Imbas QR Code Untuk Pembayaran</h5>
                <p class="text-muted small mb-3">Sila buat bayaran tepat sebanyak <strong class="text-danger">RM {{ number_format($application->total_amount, 2) }}</strong></p>
                
                <div class="mb-3">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=FOTOIC-JPN-PAYMENT-{{ $application->reference_no }}" alt="QR Pembayaran" class="img-thumbnail p-2 shadow-sm">
                </div>

                <div class="alert alert-warning border-0 text-start mt-2 no-print">
                    <h6 class="fw-bold mb-1">Langkah Seterusnya:</h6>
                    <ol class="mb-0 ps-3 small">
                        <li>Lakukan imbasan QR & selesaikan pembayaran.</li>
                        <li>Hantar resit bayaran ke emel: <strong>bayaran@fotoic.jpn.gov.my</strong></li>
                        <li>Sertakan <strong>No. Rujukan ({{ $application->reference_no }})</strong> sebagai Tajuk / Subjek Emel.</li>
                    </ol>
                </div>

                <!-- UTK BUTANG CETAK / DOWNLOAD PDF -->
                <div class="mt-3 no-print d-flex justify-content-center gap-2">
                    <button onclick="window.print()" class="btn btn-danger btn-lg px-4 fw-bold shadow-sm">
                        <i class="bi bi-file-earmark-pdf"></i> Muat Turun PDF / Cetak
                    </button>
                    <a href="{{ route('applications.create') }}" class="btn btn-outline-primary btn-lg px-4">
                        Permohonan Baru
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>
</body>
</html>