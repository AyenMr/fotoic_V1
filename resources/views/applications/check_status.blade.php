<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Rasmi FotoIC | Jabatan Pendaftaran Negara Malaysia</title>
    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">

    <style>
        :root {
            --gov-navy: #09152b;
            --gov-navy-mid: #0f2347;
            --gov-blue: #1d4ed8;
            --gov-gold: #eab308;
            --gov-red: #dc2626;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-900: #0f172a;
        }

        body {
            background-color: var(--slate-50);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--slate-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* 1. OFFICIAL GOVERNMENT MASTHEAD */
        .gov-masthead {
            background-color: #060e1e;
            color: #cbd5e1;
            font-size: 0.75rem;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .flag-stripes {
            display: inline-flex;
            width: 18px;
            height: 12px;
            border-radius: 2px;
            background: linear-gradient(180deg, #cc0001 0%, #cc0001 25%, #ffffff 25%, #ffffff 50%, #cc0001 50%, #cc0001 75%, #010066 75%, #010066 100%);
            box-shadow: 0 0 0 1px rgba(255,255,255,0.2);
        }

        /* 2. EXECUTIVE NAVBAR */
        .exec-navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--slate-200);
            padding: 0.85rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-emblem {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .brand-logo-frame {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
        }

        .brand-divider {
            width: 1px;
            height: 30px;
            background: var(--slate-200);
        }

        .btn-apply-exec {
            background: var(--gov-navy);
            color: #ffffff;
            border: 1px solid var(--gov-navy);
            border-radius: 10px;
            padding: 0.55rem 1.15rem;
            font-weight: 700;
            font-size: 0.86rem;
            transition: all 0.2s ease;
        }

        .btn-apply-exec:hover {
            background: var(--gov-blue);
            border-color: var(--gov-blue);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.25);
        }

        .btn-staff-portal {
            background: transparent;
            color: var(--slate-600);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            padding: 0.55rem 1rem;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .btn-staff-portal:hover {
            background: var(--slate-100);
            color: var(--slate-900);
            border-color: #cbd5e1;
        }

        /* 3. ARCHITECTURAL HERO SECTION */
        .exec-hero {
            background-color: var(--gov-navy);
            background-image:
                radial-gradient(at 100% 0%, rgba(29, 78, 216, 0.4) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(234, 179, 8, 0.12) 0px, transparent 45%),
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 36px 36px, 36px 36px;
            position: relative;
            padding: 4rem 0 4.5rem;
            border-bottom: 4px solid var(--gov-gold);
        }

        .agency-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(234, 179, 8, 0.14);
            border: 1px solid rgba(234, 179, 8, 0.35);
            color: #fef08a;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .hero-title {
            font-size: clamp(1.9rem, 3.2vw, 2.65rem);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.18;
            letter-spacing: -0.025em;
        }

        .hero-metric-item {
            border-left: 2px solid rgba(255, 255, 255, 0.18);
            padding-left: 1rem;
        }

        /* COMMAND SEARCH TERMINAL CARD */
        .terminal-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .mode-switcher {
            display: inline-flex;
            background: var(--slate-100);
            padding: 4px;
            border-radius: 10px;
            width: 100%;
            margin-bottom: 1.25rem;
        }

        .mode-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--slate-600);
            transition: all 0.2s ease;
        }

        .mode-btn.active {
            background: #ffffff;
            color: var(--gov-blue);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        .command-input-wrap {
            position: relative;
        }

        .command-input {
            height: 56px;
            padding-left: 3rem;
            padding-right: 1rem;
            border-radius: 12px;
            border: 2px solid var(--slate-200);
            font-size: 0.98rem;
            font-weight: 600;
            color: var(--slate-900);
            background: var(--slate-50);
            transition: all 0.2s ease;
        }

        .command-input:focus {
            background: #ffffff;
            border-color: var(--gov-blue);
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
            outline: none;
        }

        .command-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.2rem;
            pointer-events: none;
        }

        .btn-verify-submit {
            height: 52px;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            box-shadow: 0 10px 20px -5px rgba(29, 78, 216, 0.4);
            transition: all 0.2s ease;
        }

        .btn-verify-submit:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 14px 24px -5px rgba(29, 78, 216, 0.5);
        }

        /* 4. OFFICIAL RESULT DOCKET */
        .docket-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-top: 5px solid var(--gov-blue);
            border-radius: 16px;
            box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .docket-header {
            background: linear-gradient(90deg, #f8fafc 0%, #ffffff 100%);
            border-bottom: 1px solid var(--slate-200);
            padding: 1.25rem 1.75rem;
        }

        /* Horizontal Stepper */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 2rem 0 2.25rem;
        }

        .stepper-wrapper::before {
            content: "";
            position: absolute;
            top: 22px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: var(--slate-200);
            z-index: 1;
        }

        .stepper-progress {
            position: absolute;
            top: 22px;
            left: 10%;
            height: 3px;
            background: #10b981;
            z-index: 2;
            transition: width 0.6s ease;
        }

        .step-node {
            position: relative;
            z-index: 3;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid var(--slate-200);
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .step-node.done .step-circle {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
            box-shadow: 0 0 0 5px rgba(16, 185, 129, 0.14);
        }

        .step-node.done .step-title {
            color: var(--slate-900);
            font-weight: 700;
        }

        .step-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
        }

        .meta-tile {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 1rem 1.2rem;
            height: 100%;
        }

        .meta-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin-bottom: 4px;
            display: block;
        }

        /* Status Pills */
        .gov-status-pill {
            padding: 0.42rem 1rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .pill-warn { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .pill-info { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
        .pill-proc { background: #e0e7ff; color: #3730a3; border: 1px solid #a5b4fc; }
        .pill-ok   { background: #dcfce7; color: #166534; border: 1px solid #86efac; }

        /* 5. BENTO SUPPORT & FAQ SECTION */
        .bento-card {
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 16px;
            padding: 1.75rem;
            height: 100%;
        }

        .helpdesk-dark-card {
            background: linear-gradient(155deg, var(--gov-navy) 0%, var(--gov-navy-mid) 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 1.85rem;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .helpdesk-contact-row {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .accordion-gov .accordion-item {
            border: 1px solid var(--slate-200);
            border-radius: 12px !important;
            margin-bottom: 0.75rem;
            overflow: hidden;
        }

        .accordion-gov .accordion-button {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--slate-900);
            background: #ffffff;
            padding: 1rem 1.25rem;
            box-shadow: none !important;
        }

        .accordion-gov .accordion-button:not(.collapsed) {
            color: var(--gov-blue);
            background: #f8fafc;
        }

        /* 6. OPTIMASI PENUH SKRIN TELEFON PINTAR (MOBILE UX) */
        @media (max-width: 767.98px) {
            .gov-masthead {
                font-size: 0.68rem;
                text-align: center;
            }
            .gov-masthead .container {
                justify-content: center !important;
            }
            .exec-navbar {
                padding: 0.65rem 0;
            }
            .brand-logo-frame {
                width: 40px;
                height: 40px;
            }
            .btn-apply-exec {
                padding: 0.45rem 0.85rem;
                font-size: 0.78rem;
            }
            .btn-staff-portal {
                padding: 0.45rem 0.7rem;
            }
            .exec-hero {
                padding: 2.25rem 0 3rem;
            }
            .hero-metric-item {
                padding-left: 0.65rem;
            }
            .hero-metric-item .fs-5 {
                font-size: 0.95rem !important;
            }
            .terminal-card {
                padding: 1.35rem;
                border-radius: 16px;
            }
            .mode-btn {
                font-size: 0.74rem;
                padding: 0.45rem 0.4rem;
            }
            .command-input {
                font-size: 0.88rem;
                height: 50px;
            }

            /* Tukar Stepper Melintang kepada Senarai Menegak Kemas di Mobile */
            .stepper-wrapper {
                flex-direction: column;
                gap: 1.1rem;
                margin: 1.5rem 0;
                padding-left: 0.5rem;
            }
            .stepper-wrapper::before {
                top: 10px;
                bottom: 10px;
                left: 25px;
                right: auto;
                width: 3px;
                height: auto;
            }
            .stepper-progress {
                display: none;
            }
            .step-node {
                display: flex;
                align-items: center;
                gap: 14px;
                text-align: left;
            }
            .step-circle {
                margin: 0;
                width: 40px;
                height: 40px;
                font-size: 1rem;
                flex-shrink: 0;
            }
            .step-title {
                font-size: 0.88rem;
            }
            .docket-header {
                padding: 1rem 1.25rem;
            }
            .bento-card, .helpdesk-dark-card {
                padding: 1.35rem;
            }
        }
    </style>
</head>
<body>

<!-- 1. JALUR RASMI AGENSI KERAJAAN -->
<div class="gov-masthead">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="flag-stripes"></span>
            <span>Portal Rasmi Agensi Kerajaan Malaysia &bull; <strong>Jabatan Pendaftaran Negara (JPN)</strong></span>
        </div>
        <div class="d-none d-md-flex align-items-center gap-3 text-white-50">
            <span><i class="bi bi-shield-lock-fill text-success me-1"></i>Sambungan Selamat & Terenkripsi</span>
            <span>|</span>
            <span>Waktu Operasi: Isnin – Jumaat (8:00 PG – 5:00 PTG)</span>
        </div>
    </div>
</div>

<!-- 2. HEADER NAVIGASI EKSEKUTIF -->
<nav class="exec-navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('status.check') }}" class="brand-emblem">
            <div class="brand-logo-frame">
                <img src="{{ asset('images/jpn.png') }}" alt="Logo JPN" style="height: 34px; width: auto;">
            </div>
            <div class="brand-divider d-none d-sm-block"></div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-extrabold text-dark" style="font-size: 1.15rem; letter-spacing: -0.02em;">e-FotoIC</span>
                    <span class="badge rounded-pill" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.68rem;">RASMI</span>
                </div>
                <small class="text-muted d-block" style="font-size: 0.74rem; font-weight: 500;">Jabatan Pendaftaran Negara Malaysia</small>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('applications.create') }}" class="btn-apply-exec text-decoration-none d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-plus"></i>
                <span>Permohonan Baru</span>
            </a>
            <a href="{{ route('admin.login') }}" class="btn-staff-portal text-decoration-none d-flex align-items-center gap-2" title="Log Masuk Pegawai JPN">
                <i class="bi bi-person-lock"></i>
                <span class="d-none d-md-inline">Log Masuk Pegawai</span>
            </a>
        </div>
    </div>
</nav>

<!-- 3. SPLIT ARCHITECTURAL HERO & TERMINAL SEMAKAN -->
<section class="exec-hero">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- KIRI: COPYWRITING KORPORAT & INDIKATOR PERKHIDMATAN -->
            <div class="col-lg-7 text-white">
                <div class="agency-pill mb-3">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>Sistem Semakan Bersepadu JPN</span>
                </div>

                <h1 class="hero-title mb-3">
                    Semakan Status Permohonan &amp; Penjejakan Dokumen FotoIC
                </h1>

                <p class="text-white-50 mb-4" style="font-size: 1rem; line-height: 1.7; max-width: 580px;">
                    Akses status pengesahan bayaran, peringkat cetakan dokumen rasmi di Ibu Pejabat JPN Putrajaya, serta nombor penjejakan penghantaran kurier anda secara terus dan sahih.
                </p>

                <!-- 3 METRIK KEPERCAYAAN -->
                <div class="row g-3 pt-2">
                    <div class="col-4">
                        <div class="hero-metric-item">
                            <div class="fw-extrabold fs-5 text-white">Masa Nyata</div>
                            <small class="text-white-50" style="font-size: 0.78rem;">Kemaskini Pangkalan Data</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-metric-item">
                            <div class="fw-extrabold fs-5 text-warning">HQ &amp; Kurier</div>
                            <small class="text-white-50" style="font-size: 0.78rem;">Sokongan Kutipan &amp; Pos</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-metric-item">
                            <div class="fw-extrabold fs-5 text-white">24 / 7</div>
                            <small class="text-white-50" style="font-size: 0.78rem;">Akses Semakan Dalam Talian</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: KAD TERMINAL SEMAKAN -->
            <div class="col-lg-5">
                <div class="terminal-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="fw-extrabold text-dark mb-0" style="letter-spacing: -0.01em;">Semak Rekod Permohonan</h5>
                            <small class="text-muted">Pilih kaedah carian di bawah</small>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #eff6ff; color: #1d4ed8;">
                            <i class="bi bi-upc-scan fs-5"></i>
                        </div>
                    </div>

                    <!-- TAB PENUKAR MOD CARIAN (UX MESRA PENGGUNA) -->
                    <div class="mode-switcher" role="tablist">
                        <button type="button" class="mode-btn active" id="btnModeRef" onclick="switchSearchMode('ref')">
                            <i class="bi bi-hash me-1"></i> ID Rujukan
                        </button>
                        <button type="button" class="mode-btn" id="btnModeIc" onclick="switchSearchMode('ic')">
                            <i class="bi bi-person-vcard me-1"></i> No. Kad Pengenalan
                        </button>
                    </div>

                    <form action="{{ route('status.process') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary mb-1" id="searchLabel">
                                Nombor Rujukan Permohonan
                            </label>
                            <div class="command-input-wrap">
                                <i class="bi bi-search command-icon" id="searchIcon"></i>
                                <input
                                    type="text"
                                    name="search_query"
                                    id="searchInput"
                                    class="form-control command-input font-mono"
                                    placeholder="FOTOIC-20260001-NMHAAQ"
                                    value="{{ request('search_query') }}"
                                    autocomplete="off"
                                    required
                                >
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-muted" id="searchHint" style="font-size: 0.75rem;">
                                    Tertera pada resit atau ringkasan permohonan anda.
                                </small>
                                @if(request('search_query'))
                                    <a href="{{ route('status.check') }}" class="small fw-bold text-decoration-none text-danger" style="font-size: 0.75rem;">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>

                        <button type="submit" class="btn-verify-submit w-100 d-flex align-items-center justify-content-center gap-2">
                            <span>Semak Status Sekarang</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </form>

                    @if(session('error'))
                        <div class="alert border-0 rounded-3 d-flex align-items-start gap-2 small mb-0 mt-3 p-3" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #dc2626 !important;">
                            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                            <div>
                                <strong class="d-block">Rekod Tidak Dijumpai</strong>
                                <span>{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 4. RUANG KEPUTUSAN & PANDUAN MAKLUMAT -->
<main class="py-5 flex-grow-1">
    <div class="container">

        <!-- JIKA ADA KEPUTUSAN CARIAN: PAPARKAN SIJIL DOCKET RASMI -->
        @if(isset($application))
            @php
                $progressWidth = '0%';
                $statusLabel = $application->status;
                $pillClass = 'pill-warn';

                if ($application->status === 'PENDING_PAYMENT') {
                    $progressWidth = '0%';
                    $statusLabel = 'Menunggu Bayaran';
                    $pillClass = 'pill-warn';
                } elseif ($application->status === 'PAID') {
                    $progressWidth = '27%';
                    $statusLabel = 'Bayaran Disahkan';
                    $pillClass = 'pill-info';
                } elseif ($application->status === 'PROCESSING') {
                    $progressWidth = '54%';
                    $statusLabel = 'Dalam Proses Cetakan';
                    $pillClass = 'pill-proc';
                } elseif ($application->status === 'READY_FOR_COLLECTION') {
                    $progressWidth = '80%';
                    $statusLabel = 'Sedia Diambil di HQ';
                    $pillClass = 'pill-ok';
                } elseif ($application->status === 'DISPATCHED') {
                    $progressWidth = '80%';
                    $statusLabel = 'Telah Diserah Kurier';
                    $pillClass = 'pill-ok';
                } elseif ($application->status === 'COMPLETED') {
                    $progressWidth = '80%';
                    $statusLabel = 'Selesai Sepenuhnya';
                    $pillClass = 'pill-ok';
                }
            @endphp

            <div class="docket-card mb-5" id="resultSection">
                <div class="docket-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <span class="text-muted small fw-bold text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                            Rekod Rasmi Permohonan Dijumpai
                        </span>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="font-mono fw-extrabold text-dark fs-5">{{ $application->reference_no }}</span>
                            <button type="button" class="btn btn-sm btn-light border rounded-2 py-0 px-2 text-secondary" onclick="copyValue('{{ $application->reference_no }}', this)" title="Salin ID Rujukan">
                                <i class="bi bi-copy"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="gov-status-pill {{ $pillClass }}">
                            <i class="bi bi-circle-fill" style="font-size: 7px;"></i>
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                <div class="p-4 p-lg-5">
                    <!-- STEPPER PERKEMBANGAN -->
                    <div class="stepper-wrapper">
                        <div class="stepper-progress" style="width: {{ $progressWidth }};"></div>

                        <div class="step-node {{ in_array($application->status, ['PENDING_PAYMENT', 'PAID', 'PROCESSING', 'DISPATCHED', 'READY_FOR_COLLECTION', 'COMPLETED']) ? 'done' : '' }}">
                            <div class="step-circle"><i class="bi bi-file-earmark-text"></i></div>
                            <div class="step-title">Pendaftaran</div>
                        </div>

                        <div class="step-node {{ in_array($application->status, ['PAID', 'PROCESSING', 'DISPATCHED', 'READY_FOR_COLLECTION', 'COMPLETED']) ? 'done' : '' }}">
                            <div class="step-circle"><i class="bi bi-credit-card-check"></i></div>
                            <div class="step-title">Pengesahan Bayaran</div>
                        </div>

                        <div class="step-node {{ in_array($application->status, ['PROCESSING', 'DISPATCHED', 'READY_FOR_COLLECTION', 'COMPLETED']) ? 'done' : '' }}">
                            <div class="step-circle"><i class="bi bi-printer"></i></div>
                            <div class="step-title">Semakan &amp; Cetakan</div>
                        </div>

                        @if($application->collection_type == 'HQ')
                            <div class="step-node {{ in_array($application->status, ['READY_FOR_COLLECTION', 'COMPLETED']) ? 'done' : '' }}">
                                <div class="step-circle"><i class="bi bi-building-check"></i></div>
                                <div class="step-title">Kutipan Kaunter HQ</div>
                            </div>
                        @else
                            <div class="step-node {{ in_array($application->status, ['DISPATCHED', 'COMPLETED']) ? 'done' : '' }}">
                                <div class="step-circle"><i class="bi bi-truck"></i></div>
                                <div class="step-title">Penghantaran Pos</div>
                            </div>
                        @endif
                    </div>

                    <!-- BUTIRAN DOKUMEN PEMOHON -->
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <div class="meta-tile">
                                <span class="meta-label">Nama Pemohon</span>
                                <div class="fw-bold text-dark">{{ $application->applicant_name }}</div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="meta-tile">
                                <span class="meta-label">Kategori Permohonan</span>
                                <div class="fw-bold text-dark">
                                    <i class="bi {{ $application->application_type == 'INDIVIDUAL' ? 'bi-person-badge' : 'bi-people' }} text-primary me-1"></i>
                                    {{ $application->application_type == 'INDIVIDUAL' ? 'Siri Individu' : 'Siri Keluarga' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="meta-tile">
                                <span class="meta-label">Mod Penerimaan</span>
                                <div class="fw-bold text-dark">
                                    @if($application->collection_type == 'HQ')
                                        <i class="bi bi-geo-alt-fill text-success me-1"></i> Kutip Sendiri HQ
                                    @else
                                        <i class="bi bi-box-seam-fill text-primary me-1"></i> Pos Kurier Berdaftar
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="meta-tile">
                                @if($application->collection_type != 'HQ')
                                    <span class="meta-label">No. Tracking Kurier</span>
                                    @if($application->tracking_number)
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="font-mono fw-bold text-primary">{{ $application->tracking_number }}</span>
                                            <button type="button" class="btn btn-sm btn-white border py-0 px-2" onclick="copyValue('{{ $application->tracking_number }}', this)">
                                                <i class="bi bi-copy"></i>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted fw-semibold small">Menunggu Serahan Pos</span>
                                    @endif
                                @else
                                    <span class="meta-label">Lokasi Kutipan</span>
                                    <div class="fw-bold text-dark">Ibu Pejabat JPN Putrajaya</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($application->status === 'PENDING_PAYMENT')
                        <div class="mt-4 p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: #fffbeb; border: 1px solid #fde68a;">
                            <div class="d-flex align-items-center gap-2 text-dark small fw-semibold">
                                <i class="bi bi-info-circle-fill text-warning fs-5"></i>
                                <span>Permohonan ini masih berstatus menunggu bayaran. Sila lengkapkan pembayaran untuk memulakan proses cetakan.</span>
                            </div>
                            <a href="{{ route('applications.summary', $application->reference_no) }}" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-bold">
                                Buka Ringkasan Bayaran <i class="bi bi-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- 5. BENTO GRID: PANDUAN, SOALAN LAZIM INTERAKTIF & MEJA BANTUAN -->
        <div class="row g-4">

            <!-- PANDUAN & FAQ AKORDION (8 KOLUM) -->
            <div class="col-lg-8">
                <div class="bento-card">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <span class="text-primary fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.06em;">Panduan Perkhidmatan</span>
                            <h5 class="fw-extrabold text-dark mb-0">Maklumat Penting &amp; Soalan Lazim</h5>
                        </div>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">Info Pemohon</span>
                    </div>

                    <!-- SENARAI SEMAK RINGKAS -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <i class="bi bi-person-check-fill text-primary fs-5 d-block mb-2"></i>
                                <div class="fw-bold small text-dark">1. Butiran KPT Tepat</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Pastikan ejaan nama dan 12 digit No. KPT tepat mengikut rekod JPN.</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <i class="bi bi-qr-code-scan text-primary fs-5 d-block mb-2"></i>
                                <div class="fw-bold small text-dark">2. Simpan ID Rujukan</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Gunakan kod rujukan FOTOIC-... untuk semakan pantas pada bila-bila masa.</small>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                <i class="bi bi-truck text-primary fs-5 d-block mb-2"></i>
                                <div class="fw-bold small text-dark">3. Penjejakan Pos</div>
                                <small class="text-muted" style="font-size: 0.78rem;">Nombor tracking kurier dipaparkan automatik sebaik bungkusan diserahkan.</small>
                            </div>
                        </div>
                    </div>

                    <!-- AKORDION FAQ -->
                    <div class="accordion accordion-gov" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimanakah cara menyemak jika saya terlupa ID Rujukan Permohonan?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-secondary pt-0">
                                    Anda boleh memilih tab <strong>No. Kad Pengenalan</strong> pada kotak carian di atas dan masukkan 12 digit nombor kad pengenalan pemohon tanpa tanda sengkang (-). Sistem akan memaparkan rekod permohonan terkini anda secara automatik.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Bilakah nombor penjejakan kurier (Tracking Number) akan dikemaskini?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small text-secondary pt-0">
                                    Bagi permohonan yang memilih kaedah penghantaran pos (Semenanjung atau Sabah/Sarawak), nombor penjejakan kurier akan dimasukkan oleh pegawai bertugas sebaik sahaja dokumen selesai dicetak dan diserahkan kepada pihak kurier.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MEJA BANTUAN RASMI JPN (4 KOLUM) -->
            <div class="col-lg-4">
                <div class="helpdesk-dark-card d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(255,255,255,0.1); font-size: 0.75rem; font-weight: 600;">
                            <i class="bi bi-headset text-warning"></i> Khidmat Pelanggan
                        </div>
                        <h5 class="fw-extrabold mb-2">Urusetia FotoIC JPN</h5>
                        <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                            Perlukan bantuan lanjut berkaitan pengesahan bayaran atau status dokumen anda? Hubungi saluran rasmi Ibu Pejabat JPN Putrajaya:
                        </p>

                        <div class="d-flex flex-column gap-3">
                            <div class="helpdesk-contact-row">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(59, 130, 246, 0.25); color: #93c5fd;">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div>
                                    <small class="text-white-50 d-block" style="font-size: 0.72rem;">Talian Rasmi Urusetia</small>
                                    <strong class="font-mono" style="font-size: 0.92rem;">03-8880 7992</strong>
                                </div>
                            </div>

                            <div class="helpdesk-contact-row">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(234, 179, 8, 0.2); color: #fde047;">
                                    <i class="bi bi-envelope-paper-fill"></i>
                                </div>
                                <div>
                                    <small class="text-white-50 d-block" style="font-size: 0.72rem;">Emel Pertanyaan</small>
                                    <strong style="font-size: 0.92rem;">fotoic@jpn.gov.my</strong>
                                </div>
                            </div>

                            <div class="helpdesk-contact-row">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(16, 185, 129, 0.2); color: #6ee7b7;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <small class="text-white-50 d-block" style="font-size: 0.72rem;">Ibu Pejabat</small>
                                    <strong style="font-size: 0.85rem;">No. 20, Persiaran Perdana, Presint 2, 62551 Putrajaya</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top border-white border-opacity-10">
                        <a href="{{ route('applications.create') }}" class="btn btn-warning w-100 rounded-3 fw-bold text-dark py-2">
                            Buat Permohonan Baru <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>
</main>

<!-- FOOTER RASMI -->
<footer class="bg-white border-top py-4 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 small text-muted">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/jpn.png') }}" alt="JPN" style="height: 24px; width: auto; opacity: 0.85;">
            <span>&copy; 2026 <strong>Jabatan Pendaftaran Negara Malaysia</strong>. Hak Cipta Terpelihara.</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span>Paparan Terbaik: Chrome / Edge Terkini</span>
            <span class="badge bg-light text-dark border">Sistem e-FotoIC v2.0</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function switchSearchMode(mode) {
        const btnRef = document.getElementById('btnModeRef');
        const btnIc  = document.getElementById('btnModeIc');
        const label  = document.getElementById('searchLabel');
        const input  = document.getElementById('searchInput');
        const hint   = document.getElementById('searchHint');
        const icon   = document.getElementById('searchIcon');

        if (mode === 'ic') {
            btnIc.classList.add('active');
            btnRef.classList.remove('active');
            label.innerText = 'Nombor Kad Pengenalan Pemohon (12 Digit)';
            input.placeholder = 'Contoh: 900101145566';
            hint.innerText = 'Masukkan 12 digit No. KPT tanpa tanda sengkang (-).';
            icon.className = 'bi bi-person-vcard command-icon';
        } else {
            btnRef.classList.add('active');
            btnIc.classList.remove('active');
            label.innerText = 'Nombor Rujukan Permohonan';
            input.placeholder = 'FOTOIC-20260001-NMHAAQ';
            hint.innerText = 'Tertera pada resit atau ringkasan permohonan anda.';
            icon.className = 'bi bi-search command-icon';
        }
        input.focus();
    }

    function copyValue(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const oldHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
            setTimeout(() => { btn.innerHTML = oldHtml; }, 1500);
        });
    }

    // Auto-scroll lembut ke kad keputusan jika carian baru dibuat
    @if(isset($application))
        window.addEventListener('DOMContentLoaded', () => {
            const el = document.getElementById('resultSection');
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    @endif
</script>

</body>
</html>