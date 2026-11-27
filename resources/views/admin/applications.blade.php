@extends('admin.layout')

@section('content')
<style>
    .filter-panel {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }
    .filter-panel .form-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 0.35rem;
    }
    .filter-panel .form-control,
    .filter-panel .form-select {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
        background-color: #ffffff;
    }
    .filter-panel .form-control:focus,
    .filter-panel .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .table-apps thead th {
        background: #ffffff;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.95rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .table-apps tbody td {
        padding: 0.95rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.875rem;
    }
    .table-apps tbody tr {
        transition: background-color 0.15s ease;
    }
    .table-apps tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-apps tbody tr.selected-row {
        background-color: #eff6ff;
    }

    .status-pill {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.8rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .status-pending { background: #f1f5f9; color: #475569; }
    .status-new     { background: #dcfce7; color: #15803d; }
    .status-process { background: #e0f2fe; color: #0369a1; }
    .status-done    { background: #0f172a; color: #ffffff; }

    /* Floating Bulk Action Bar */
    .bulk-action-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(120px);
        background: #0f172a;
        color: #ffffff;
        padding: 0.85rem 1.5rem;
        border-radius: 999px;
        box-shadow: 0 20px 35px -5px rgba(15, 23, 42, 0.4);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        z-index: 1050;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .bulk-action-bar.active {
        transform: translateX(-50%) translateY(0);
    }
</style>

<!-- HEADER HALAMAN -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.02em;">Senarai Permohonan</h3>
        <p class="text-muted small mb-0">Urus permohonan pelanggan, tapis rekod mengikut kriteria, dan eksport laporan pos.</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.applications.export_pos') }}" class="btn btn-success rounded-3 px-3 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-spreadsheet-fill"></i> Eksport Senarai Pos (CSV)
        </a>

        <button type="button" class="btn btn-dark rounded-3 px-3 py-2 fw-semibold shadow-sm d-flex align-items-center gap-2" onclick="printSelected()">
            <i class="bi bi-printer-fill"></i> Cetak Dipilih
        </button>
    </div>
</div>

<!-- BORANG KHAS UNTUK CETAK DIPILIH (OPEN IN NEW TAB) -->
<form id="printSelectedForm" action="{{ route('admin.applications.print_selected') }}" method="POST" target="_blank" class="d-none">
    @csrf
    <div id="selectedIdsContainer"></div>
</form>

<div class="ui-card overflow-hidden">
    <!-- TOP BAR: CARIAN PANTAS & PAPARAN ENTRIES -->
    <div class="px-4 py-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="input-group" style="width: 300px;">
                <span class="input-group-text bg-light border-end-0 text-muted rounded-start-3"><i class="bi bi-search"></i></span>
                <input type="text" id="globalSearch" class="form-control border-start-0 rounded-end-3 bg-light" placeholder="Carian pantas nama / ID / IC..." onkeyup="filterTable()">
            </div>

            <button class="btn btn-outline-secondary rounded-3 fw-semibold d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#advancedFilterDrawer" aria-expanded="true">
                <i class="bi bi-funnel"></i> Penapis Terperinci
                @if(request()->hasAny(['uid', 'nama', 'ic', 'email', 'status', 'siri', 'tarikh']))
                    <span class="badge bg-primary rounded-pill">Aktif</span>
                @endif
            </button>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="small text-muted fw-medium">Papar</span>
            <select id="entriesSelect" class="form-select form-select-sm rounded-3" style="width: 78px;" onchange="changeEntries(this.value)">
                <option value="10" {{ request('entries') == '10' ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('entries') == '25' || !request('entries') ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('entries') == '50' ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('entries') == '100' ? 'selected' : '' }}>100</option>
            </select>
            <span class="small text-muted fw-medium">rekod</span>
        </div>
    </div>

    <!-- PANEL PENAPIS TERPERINCI (BERSIH & TERSUSUN) -->
    <div class="collapse show" id="advancedFilterDrawer">
        <form action="{{ route('admin.applications') }}" method="GET" id="filterForm" class="filter-panel">
            <input type="hidden" name="entries" value="{{ request('entries', 25) }}">
            
            <div class="row g-3 align-items-end">
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label">ID Permohonan</label>
                    <input type="text" name="uid" class="form-control" placeholder="FOTOIC-..." value="{{ request('uid') }}">
                </div>
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label">Nama Pemohon</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama penuh" value="{{ request('nama') }}">
                </div>
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label">No. Kad Pengenalan</label>
                    <input type="text" name="ic" class="form-control" placeholder="Contoh: 900101..." value="{{ request('ic') }}">
                </div>
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label">Status Permohonan</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="PENDING_PAYMENT" {{ request('status') == 'PENDING_PAYMENT' ? 'selected' : '' }}>Menunggu Bayaran</option>
                        <option value="PAID" {{ request('status') == 'PAID' ? 'selected' : '' }}>Baru</option>
                        <option value="PROCESSING" {{ request('status') == 'PROCESSING' ? 'selected' : '' }}>Diproses</option>
                        <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-4 col-xl-2">
                    <label class="form-label">Jenis Siri</label>
                    <select name="siri" class="form-select">
                        <option value="">Semua Siri</option>
                        <option value="INDIVIDUAL" {{ request('siri') == 'INDIVIDUAL' ? 'selected' : '' }}>Individu</option>
                        <option value="FAMILY" {{ request('siri') == 'FAMILY' ? 'selected' : '' }}>Keluarga</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-4 col-xl-2">
                    <label class="form-label">Tarikh Mohon</label>
                    <input type="date" name="tarikh" class="form-control" value="{{ request('tarikh') }}">
                </div>

                <!-- Baris kedua untuk Emel & Butang Tapis -->
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <label class="form-label">Alamat Emel</label>
                    <input type="text" name="email" class="form-control" placeholder="pemohon@email.com" value="{{ request('email') }}">
                </div>
                <div class="col-sm-6 col-md-8 col-xl-9 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.applications') }}" class="btn btn-light border rounded-3 px-3 fw-semibold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Set Semula
                    </a>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-search me-1"></i> Tapis Rekod
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- JADUAL UTAMA -->
    <div class="table-responsive">
        <table class="table table-apps mb-0" id="applicationsTable">
            <thead>
                <tr>
                    <th width="42" class="text-center">
                        <input type="checkbox" class="form-check-input" id="checkAll" onclick="toggleCheckAll(this)">
                    </th>
                    <th>ID Permohonan</th>
                    <th>Pemohon & Hubungan</th>
                    <th>No. KPT</th>
                    <th>Status</th>
                    <th>Siri</th>
                    <th>Tarikh Mohon</th>
                    <th class="text-end">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr class="printable-row" data-id="{{ $app->id }}">
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input row-checkbox" value="{{ $app->id }}" onchange="updateSelectionUI(this)">
                    </td>
                    <td>
                        <a href="{{ route('admin.applications.show', $app->id) }}" class="font-mono fw-semibold text-primary text-decoration-none">
                            {{ $app->reference_no }}
                        </a>
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $app->applicant_name }}</div>
                        <div class="text-muted small">{{ $app->applicant_email }}</div>
                    </td>
                    <td>
                        <span class="font-mono text-secondary">{{ $app->applicant_ic }}</span>
                    </td>
                    <td>
                        @if($app->status == 'PENDING_PAYMENT')
                            <span class="status-pill status-pending"><i class="bi bi-clock"></i> Menunggu Bayaran</span>
                        @elseif($app->status == 'PAID')
                            <span class="status-pill status-new"><i class="bi bi-stars"></i> Baru</span>
                        @elseif($app->status == 'PROCESSING')
                            <span class="status-pill status-process"><i class="bi bi-arrow-repeat"></i> Diproses</span>
                        @else
                            <span class="status-pill status-done"><i class="bi bi-check2"></i> Selesai</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-medium">
                            {{ $app->application_type == 'INDIVIDUAL' ? 'Individu' : 'Keluarga' }}
                        </span>
                    </td>
                    <td class="text-muted small text-nowrap">
                        {{ $app->created_at->format('d/m/Y') }}<br>
                        <span class="text-secondary" style="font-size: 0.75rem;">{{ $app->created_at->format('h:i A') }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-primary btn-sm rounded-3 px-3 fw-semibold">
                            Lihat Butiran
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="text-muted mb-2"><i class="bi bi-inbox fs-1"></i></div>
                        <h6 class="fw-bold text-dark mb-1">Tiada Rekod Ditemui</h6>
                        <p class="text-muted small mb-0">Cuba ubah kata kunci carian atau tekan butang Set Semula.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION FOOTER -->
    <div class="bg-white px-4 py-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small text-muted">
            Menunjukkan <strong>{{ $applications->firstItem() ?? 0 }}</strong> hingga <strong>{{ $applications->lastItem() ?? 0 }}</strong> daripada <strong>{{ $applications->total() }}</strong> permohonan
        </span>
        <div>{{ $applications->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

<!-- FLOATING BULK ACTION BAR (MUNCUL BILA CHECKBOX DIPILIH) -->
<div class="bulk-action-bar" id="bulkActionBar">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary rounded-pill fs-6" id="selectedCountBadge">0</span>
        <span class="small fw-semibold">permohonan dipilih</span>
    </div>
    <div class="vr bg-white opacity-25"></div>
    <button type="button" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-dark d-flex align-items-center gap-1" onclick="printSelected()">
        <i class="bi bi-printer-fill text-primary"></i> Cetak Borang Dipilih
    </button>
    <button type="button" class="btn btn-sm text-white-50 p-0 ms-1" onclick="clearAllSelection()" title="Batal Pilihan">
        <i class="bi bi-x-lg"></i>
    </button>
</div>

@push('scripts')
<script>
    function updateSelectionUI(checkbox) {
        if (checkbox) {
            const row = checkbox.closest('tr');
            if (row) row.classList.toggle('selected-row', checkbox.checked);
        }

        const totalChecked = document.querySelectorAll('.row-checkbox:checked').length;
        const bar = document.getElementById('bulkActionBar');
        const badge = document.getElementById('selectedCountBadge');

        badge.innerText = totalChecked;
        if (totalChecked > 0) {
            bar.classList.add('active');
        } else {
            bar.classList.remove('active');
        }
    }

    function toggleCheckAll(source) {
        const checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = source.checked;
            const row = cb.closest('tr');
            if (row) row.classList.toggle('selected-row', source.checked);
        });
        updateSelectionUI();
    }

    function clearAllSelection() {
        document.getElementById('checkAll').checked = false;
        toggleCheckAll(document.getElementById('checkAll'));
    }

    function changeEntries(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('entries', val);
        window.location.href = url.toString();
    }

    function filterTable() {
        const input = document.getElementById('globalSearch').value.toLowerCase();
        const rows = document.querySelectorAll('#applicationsTable tbody tr.printable-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }

    function printSelected() {
        const selectedCBs = document.querySelectorAll('.row-checkbox:checked');
        if (selectedCBs.length === 0) {
            alert('Sila tandakan (tick) sekurang-kurangnya satu permohonan untuk dicetak!');
            return;
        }

        const container = document.getElementById('selectedIdsContainer');
        container.innerHTML = '';

        selectedCBs.forEach(cb => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'selected_ids[]';
            hiddenInput.value = cb.value;
            container.appendChild(hiddenInput);
        });

        document.getElementById('printSelectedForm').submit();
    }
</script>
@endpush
@endsection