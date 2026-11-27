@extends('admin.layout')

@section('content')
<!-- HEADER BERSAMA BREADCRUMB & BUTANG KEMBALI -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold m-0 text-dark">Pengurusan Pengguna & Hak Akses</h4>
        <small class="text-muted">Tetapan / Pengurusan Pengguna</small>
    </div>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Tetapan
    </a>
</div>

<!-- KAD UTAMA SENARAI PEGAWAI -->
<div class="card border-0 shadow-sm rounded-3">
    <!-- CARD HEADER: TAJUK, CARIAN & BUTANG TAMBAH -->
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white p-2 rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="bi bi-people-fill fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold m-0 text-dark">Senarai Pegawai & Admin JPN</h6>
                <small class="text-muted">Kelola akaun dan tahap capaian pengguna sistem</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <!-- INPUT CARIAN PANTAUSAN -->
            <div class="input-group input-group-sm" style="width: 220px;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchUser" class="form-control border-start-0 bg-light" placeholder="Cari nama / emel..." onkeyup="filterUsers()">
            </div>

            <!-- BUTANG TAMBAH PEGAWAI BAHARU (HANYA UNTUK SUPER ADMIN) -->
            @if(session('admin_role') === 'super_admin')
            <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Pegawai
            </button>
            @endif
        </div>
    </div>

    <!-- JADUAL PEGAWAI -->
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="usersTable">
                <thead class="table-light text-secondary text-uppercase extra-small" style="font-size: 11px; letter-spacing: 0.5px;">
                    <tr>
                        <th style="width: 50px;" class="ps-4">#</th>
                        <th>Pegawai JPN</th>
                        <th>Emel Rasmi</th>
                        <th>Peranan / Hak Akses</th>
                        <th>Tarikh Dicipta</th>
                        <th class="text-end pe-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                    <tr class="user-row">
                        <td class="ps-4 fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <!-- AVATAR INITIAL -->
                                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center border border-primary-subtle" style="width: 38px; height: 38px; font-size: 13px;">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark text-uppercase mb-0" style="font-size: 13px;">{{ $u->name }}</div>
                                    <small class="text-muted extra-small" style="font-size: 11px;">ID: #OFFICER-00{{ $u->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-medium text-secondary">{{ $u->email }}</td>
                        <td>
                            @if(($u->role ?? '') === 'super_admin')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill fw-semibold">
                                    <i class="bi bi-shield-lock-fill me-1"></i> Super Admin
                                </span>
                            @else
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 rounded-pill fw-semibold">
                                    <i class="bi bi-person-badge-fill me-1"></i> Admin
                                </span>
                            @endif
                        </td>
                        <td class="text-secondary fw-medium" style="font-size: 12px;">
                            {{ \Carbon\Carbon::parse($u->created_at)->format('d/m/Y') }}
                        </td>
                        <td class="text-end pe-4">
                            @if(session('admin_role') === 'super_admin')
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-light border text-primary fw-semibold shadow-sm px-2" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}" title="Kemaskini">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                @if($u->id != session('admin_id'))
                                <form action="{{ route('admin.settings.users.delete', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Adakah anda pasti mahu memadam akaun pegawai ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger fw-semibold shadow-sm px-2" title="Padam">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            @else
                                <span class="badge bg-light text-muted border">Tiada Akses</span>
                            @endif
                        </td>
                    </tr>

                    <!-- MODAL EDIT PEGAWAI -->
                    @if(session('admin_role') === 'super_admin')
                    <div class="modal fade" id="editUserModal{{ $u->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow">
                                <form action="{{ route('admin.settings.users.update', $u->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header bg-light py-3">
                                        <h6 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-primary"></i>Kemaskini Profil Pegawai</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Nama Penuh</label>
                                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $u->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Emel Rasmi</label>
                                            <input type="email" name="email" class="form-control form-control-sm" value="{{ $u->email }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Peranan / Hak Akses</label>
                                            <select name="role" class="form-select form-select-sm" required>
                                                <option value="super_admin" {{ ($u->role ?? '') == 'super_admin' ? 'selected' : '' }}>Super Admin (Akses Penuh Keseluruhan Sistem)</option>
                                                <option value="admin" {{ ($u->role ?? '') == 'admin' || ($u->role ?? '') == 'officer' ? 'selected' : '' }}>Admin (Pengurusan Permohonan & Cetak)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Katalaluan Baharu <span class="text-muted fw-normal">(Biarkan kosong jika tiada perubahan)</span></label>
                                            <input type="password" name="password" class="form-control form-control-sm" placeholder="••••••••">
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light py-2">
                                        <button type="button" class="btn btn-secondary btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Tiada rekod pegawai dijumpai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PEGAWAI BAHARU (HANYA SUPER ADMIN) -->
@if(session('admin_role') === 'super_admin')
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.settings.users.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-light py-3">
                    <h6 class="modal-title fw-bold text-dark"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Daftar Akaun Pegawai JPN</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Penuh Pegawai</label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: HAKIM BIN LAH">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Emel Rasmi JPN</label>
                        <input type="email" name="email" class="form-control form-control-sm" required placeholder="nama@jpn.gov.my">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Peranan / Hak Akses</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="admin">Admin (Pengurusan Permohonan, Cetak & Eksport CSV)</option>
                            <option value="super_admin">Super Admin (Kawalan Penuh Keseluruhan Sistem)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Katalaluan</label>
                        <input type="password" name="password" class="form-control form-control-sm" required placeholder="••••••••">
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fw-bold px-3">Daftar Pegawai</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    // FUNGSI CARIAN PANTAUSAN NAMA / EMEL
    function filterUsers() {
        const input = document.getElementById('searchUser').value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr.user-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }
</script>
@endpush
@endsection