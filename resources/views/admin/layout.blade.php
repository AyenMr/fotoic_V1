<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pentadbiran FotoIC | Jabatan Pendaftaran Negara</title>
    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 265px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --primary-accent: #2563eb;
            --primary-soft: #eff6ff;
            --canvas-bg: #f1f5f9;
            --card-border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--canvas-bg);
            color: var(--text-main);
            overflow-x: hidden;
            margin: 0;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* SIDEBAR NAVIGATION */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-brand {
            padding: 1.35rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #fff;
        }

        .brand-logo-box {
            background: #ffffff;
            padding: 6px 8px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .sidebar-user-card {
            margin: 1rem 1rem 0.5rem;
            padding: 0.85rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 1rem 1.5rem 0.4rem;
        }

        .sidebar-nav {
            padding: 0 0.85rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.72rem 1rem;
            margin-bottom: 4px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.18s ease;
        }

        .sidebar-link i {
            font-size: 1.15rem;
            color: #94a3b8;
            transition: color 0.18s ease;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar-link:hover i {
            color: #60a5fa;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }

        .sidebar-link.active i {
            color: #ffffff;
        }

        /* MAIN CONTENT SHELL */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .admin-topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .admin-content-area {
            padding: 1.75rem;
            flex-grow: 1;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto;
        }

        /* SHARED UI COMPONENTS */
        .ui-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03), 0 4px 16px rgba(15, 23, 42, 0.02);
        }

        .btn-logout-modern {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.45rem 0.95rem;
            transition: all 0.15s ease;
        }

        .btn-logout-modern:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1035;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
</head>
<body>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <div class="brand-logo-box">
            <img src="{{ asset('images/jpn.png') }}" alt="Logo JPN" style="height: 32px; width: auto;">
        </div>
        <div>
            <div class="fw-bold fs-6 lh-1">FotoIC <span class="text-info">JPN</span></div>
            <small class="text-white-50" style="font-size: 0.7rem;">Panel Pentadbiran</small>
        </div>
    </a>

    <!-- PROFIL RINGKAS PEGAWAI -->
    <div class="sidebar-user-card">
        <div class="user-avatar-circle">
            {{ strtoupper(substr(session('admin_name', 'A'), 0, 1)) }}
        </div>
        <div class="overflow-hidden">
            <div class="fw-semibold text-white text-truncate" style="font-size: 0.85rem;">
                {{ session('admin_name', 'Pentadbir JPN') }}
            </div>
            <div>
                @if(session('admin_role') === 'super_admin')
                    <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">SUPER ADMIN</span>
                @else
                    <span class="badge bg-info text-dark" style="font-size: 0.65rem;">PEGAWAI ADMIN</span>
                @endif
            </div>
        </div>
    </div>

    <div class="nav-section-label">Menu Utama</div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.applications') }}" class="sidebar-link {{ request()->routeIs('admin.applications*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i>
            <span>Senarai Permohonan</span>
        </a>

        <div class="nav-section-label px-2 mt-2">Konfigurasi</div>

        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-sliders2"></i>
            <span>Tetapan Sistem</span>
        </a>

        <a href="{{ route('status.check') }}" target="_blank" class="sidebar-link">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>Lihat Portal Awam</span>
        </a>
    </nav>

    <div class="p-3 border-top border-white border-opacity-10">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-3 py-2 d-flex align-items-center justify-content-center gap-2 opacity-75">
                <i class="bi bi-box-arrow-left"></i> Log Keluar Sistem
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="admin-main">
    <!-- TOP NAVBAR -->
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light border d-lg-none rounded-3" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="d-none d-sm-flex align-items-center gap-2 text-muted small">
                <i class="bi bi-building text-primary"></i>
                <span>Jabatan Pendaftaran Negara Malaysia</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-light text-secondary border rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-2 fw-medium">
                <span class="bg-success rounded-circle" style="width: 8px; height: 8px;"></span>
                {{ now()->format('d M Y') }}
            </span>

            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-logout-modern d-flex align-items-center gap-1">
                    <i class="bi bi-power"></i> <span>Log Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <!-- CONTENT INJECTION -->
    <main class="admin-content-area">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div class="fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <div class="fw-medium">{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center">
        <span>&copy; 2026 <strong>Jabatan Pendaftaran Negara (JPN)</strong>. Hak Cipta Terpelihara.</span>
        <span>Sistem Pengurusan FotoIC v2.0</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('adminSidebar').classList.toggle('show');
        document.getElementById('sidebarBackdrop').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>