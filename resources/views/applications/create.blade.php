<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan FOTOIC Kenangan Terindah JPN 2026</title>
    <!-- CSS Bootstrap 5 & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-header { background: linear-gradient(135deg, #0d6efd, #0a58ca); }
        .form-section-title { border-left: 4px solid #0d6efd; padding-left: 10px; font-weight: 600; color: #0d6efd; }
        .card-option { transition: all 0.2s ease-in-out; cursor: pointer; }
        .card-option:hover { border-color: #0d6efd; background-color: #f0f7ff; }
        .sub-box { background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 8px; }
        .sub-box-pickup { border-top: 3px solid #198754; }
        .sub-box-post { border-top: 3px solid #0d6efd; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header text-white text-center py-4">
                    <h3 class="mb-1 fw-bold">Permohonan FOTOIC Kenangan Terindah JPN 2026</h3>
                    <p class="mb-0 text-white-50 small">Jabatan Pendaftaran Negara Malaysia</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <strong class="d-block mb-1">Sila betulkan ralat berikut:</strong>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('applications.store') }}" method="POST" id="applicationForm">
                        @csrf

                        <!-- 1. MAKLUMAT PEMOHON UTAMA -->
                        <h5 class="form-section-title mb-3">1. Maklumat Pemohon Utama (Wakil / Pembayar)</h5>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Penuh Pemohon *</label>
                            <input type="text" name="applicant_name" id="applicant_name" class="form-control" placeholder="Ahmad Bin Abdullah" required oninput="syncCollectorData()">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. Kad Pengenalan Pemohon *</label>
                                <input type="text" name="applicant_ic" id="applicant_ic" class="form-control" placeholder="880101015555" required oninput="syncCollectorData()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. Telefon *</label>
                                <input type="text" name="applicant_phone" id="applicant_phone" class="form-control" placeholder="0123456789" required oninput="syncCollectorData()">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Alamat Emel *</label>
                            <input type="email" name="applicant_email" id="applicant_email" class="form-control" placeholder="contoh@email.com" required oninput="syncCollectorData()">
                        </div>

                        <!-- 2. JENIS PERMOHONAN -->
                        <h5 class="form-section-title mb-3">2. Jenis Permohonan</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-check card card-option p-3 m-0 border">
                                    <input class="form-check-input" type="radio" name="application_type" id="type_individual" value="INDIVIDUAL" checked onchange="toggleFamilySection()">
                                    <label class="form-check-label w-100" for="type_individual">
                                        <span class="fw-bold d-block">Siri Individu</span>
                                        <span class="text-primary fw-bold">RM 75.00</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check card card-option p-3 m-0 border">
                                    <input class="form-check-input" type="radio" name="application_type" id="type_family" value="FAMILY" onchange="toggleFamilySection()">
                                    <label class="form-check-label w-100" for="type_family">
                                        <span class="fw-bold d-block">Siri Keluarga</span>
                                        <span class="text-primary fw-bold">RM 150.00</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- MAKLUMAT PEMILIK FOTO (KHAS UNTUK SIRI INDIVIDU) -->
                        <div id="target_individual_section" class="mb-4 p-3 bg-light border rounded">
                            <h6 class="fw-bold text-dark mb-3">Maklumat Pemilik Foto (Atas Nama Siapa Foto Dimohon)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Penuh Pemilik Foto *</label>
                                    <input type="text" name="target_name" id="target_name" class="form-control" placeholder="Nama pemilik foto dalam IC" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No. IC Pemilik Foto *</label>
                                    <input type="text" name="target_ic" id="target_ic" class="form-control" placeholder="No. IC pemilik foto" required>
                                </div>
                            </div>
                        </div>

                        <!-- SENARAI AHLI KELUARGA (HANYA SIRI KELUARGA) -->
                        <div id="family_section" class="d-none mb-4 p-3 bg-light border rounded">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-dark mb-0">Maklumat Ahli Keluarga</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" onclick="addFamilyRow()">+ Tambah Ahli</button>
                            </div>
                            <div id="family_container"></div>
                        </div>

                        <!-- 3. KAEDAH PENGHANTARAN / KUTIPAN -->
                        <h5 class="form-section-title mb-3">3. Penghantaran / Kutipan</h5>
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">Jenis Penghantaran : *</label>
                            <div class="d-flex flex-wrap gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="delivery_method" id="method_pickup" value="PICKUP" checked onchange="toggleDeliveryMethod()">
                                    <label class="form-check-label fw-semibold" for="method_pickup">
                                        <i class="bi bi-building"></i> Kutipan Sendiri di Pejabat JPN (Percuma)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="delivery_method" id="method_post" value="POST" onchange="toggleDeliveryMethod()">
                                    <label class="form-check-label fw-semibold" for="method_post">
                                        <i class="bi bi-box-seam"></i> Penghantaran Melalui Pos
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- HIDDEN FIELD UNTUK COMPATIBILITY CONTROLLER -->
                        <input type="hidden" name="collection_type" id="collection_type" value="HQ">

                        <!-- SUB-BOX A: MAKLUMAT PENGAMBIL / PENERIMA -->
                        <div id="pickup_section" class="sub-box sub-box-pickup p-3 p-md-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-dark mb-0" id="collector_title"><i class="bi bi-info-circle me-1"></i> Maklumat Pengambil / Penerima</h6>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="same_as_applicant" onchange="toggleSameAsApplicant()">
                                    <label class="form-check-label small fw-semibold text-secondary" for="same_as_applicant">
                                        Sama seperti maklumat pemohon
                                    </label>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Nama Pengambil / Penerima *</label>
                                    <input type="text" name="collector_name" id="collector_name" class="form-control" placeholder="Nama pengambil / penerima" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">No. KPT Pengambil / Penerima *</label>
                                    <input type="text" name="collector_ic" id="collector_ic" class="form-control" placeholder="XXXXXX-XX-XXXX" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Emel Pengambil / Penerima *</label>
                                    <input type="email" name="collector_email" id="collector_email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">No Telefon Pengambil / Penerima *</label>
                                    <input type="text" name="collector_phone" id="collector_phone" class="form-control" placeholder="0123456789" required>
                                </div>
                            </div>
                        </div>

                        <!-- SUB-BOX B: ALAMAT PENGHANTARAN (POS SAHAJA) -->
                        <div id="post_section" class="sub-box sub-box-post p-3 p-md-4 mb-4 d-none">
                            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt me-1"></i> Alamat Penghantaran Pos</h6>

                            <!-- Pilih Zon Pos -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Zon Penghantaran Pos *</label>
                                <select id="post_zone" class="form-select" onchange="updateCollectionType()">
                                    <option value="POST_SEMENANJUNG" selected>Penghantaran Pos - Semenanjung (+RM 10.00)</option>
                                    <option value="POST_SABAH_SARAWAK">Penghantaran Pos - Sabah / Sarawak (+RM 20.00)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Alamat Penuh (Baris 1) *</label>
                                <input type="text" name="shipping_address" id="shipping_address" class="form-control mb-2" placeholder="No. rumah, nama jalan...">
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Poskod *</label>
                                    <input type="text" name="postcode" id="postcode" class="form-control" placeholder="12345">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Negeri *</label>
                                    <select name="state" id="state" class="form-select">
                                        <option value="" disabled selected>-- Sila Pilih Negeri --</option>
                                        <option value="Johor">Johor</option>
                                        <option value="Kedah">Kedah</option>
                                        <option value="Kelantan">Kelantan</option>
                                        <option value="Melaka">Melaka</option>
                                        <option value="Negeri Sembilan">Negeri Sembilan</option>
                                        <option value="Pahang">Pahang</option>
                                        <option value="Perak">Perak</option>
                                        <option value="Perlis">Perlis</option>
                                        <option value="Pulau Pinang">Pulau Pinang</option>
                                        <option value="Sabah">Sabah</option>
                                        <option value="Sarawak">Sarawak</option>
                                        <option value="Selangor">Selangor</option>
                                        <option value="Terengganu">Terengganu</option>
                                        <option value="W.P. Kuala Lumpur">W.P. Kuala Lumpur</option>
                                        <option value="W.P. Labuan">W.P. Labuan</option>
                                        <option value="W.P. Putrajaya">W.P. Putrajaya</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold shadow-sm py-3 mt-2">Hantar & Teruskan Ke Bayaran</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let familyIndex = 0;

    document.addEventListener('DOMContentLoaded', function () {
        setupInputMasks();
    });

    // -------------------------------------------------------------
    // PENGESAHAN & MASKING MASA NYATA (REAL-TIME INPUT MASKING)
    // -------------------------------------------------------------
    function setupInputMasks() {
        // A. AUTO-FORMAT NO. IC (12 DIGIT NUMERIC ONLY)
        const icInputs = document.querySelectorAll('#applicant_ic, #target_ic, #collector_ic');
        icInputs.forEach(input => {
            input.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, ''); 
                if (value.length > 12) value = value.slice(0, 12);
                e.target.value = value;
            });
        });

        // B. FORMAT NO. TELEFON MALAYSIA (NUMERIC ONLY - MAX 11 DIGIT)
        const phoneInputs = document.querySelectorAll('#applicant_phone, #collector_phone');
        phoneInputs.forEach(input => {
            input.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 11) value = value.slice(0, 11);
                e.target.value = value;
            });
        });

        // C. REAL-TIME EMAIL VALIDATION
        const emailInputs = document.querySelectorAll('#applicant_email, #collector_email');
        emailInputs.forEach(input => {
            input.addEventListener('input', function (e) {
                const email = e.target.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (email === '') {
                    input.classList.remove('is-valid', 'is-invalid');
                } else if (emailRegex.test(email)) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            });
        });
    }

    // -------------------------------------------------------------
    // LOGIK BORANG & AHLI KELUARGA
    // -------------------------------------------------------------
    function toggleFamilySection() {
        const isFamily = document.getElementById('type_family').checked;
        const familySection = document.getElementById('family_section');
        const targetSection = document.getElementById('target_individual_section');
        const targetName = document.getElementById('target_name');
        const targetIc = document.getElementById('target_ic');

        if (isFamily) {
            familySection.classList.remove('d-none');
            targetSection.classList.add('d-none');
            targetName.removeAttribute('required');
            targetIc.removeAttribute('required');
            if (familyIndex === 0) addFamilyRow();
        } else {
            familySection.classList.add('d-none');
            targetSection.classList.remove('d-none');
            targetName.setAttribute('required', 'required');
            targetIc.setAttribute('required', 'required');
            document.getElementById('family_container').innerHTML = '';
            familyIndex = 0;
        }
    }

    function addFamilyRow() {
        const container = document.getElementById('family_container');
        const rowHTML = `
            <div class="row g-2 mb-2 align-items-center" id="family_row_${familyIndex}">
                <div class="col-md-4">
                    <input type="text" name="family_members[${familyIndex}][full_name]" class="form-control form-control-sm" placeholder="Nama Ahli" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="family_members[${familyIndex}][ic_number]" class="form-control form-control-sm family-ic-mask" placeholder="No. IC Ahli (12 Digit)" required>
                </div>
                <div class="col-md-3">
                    <select name="family_members[${familyIndex}][relationship]" class="form-select form-select-sm" required>
                        <option value="" disabled selected>-- Pilih Hubungan --</option>
                        <option value="AYAH">AYAH</option>
                        <option value="IBU">IBU</option>
                        <option value="ANAK">ANAK</option>
                        <option value="SUAMI / ISTERI">SUAMI / ISTERI</option>
                        <option value="LAIN-LAIN">LAIN-LAIN</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeFamilyRow(${familyIndex})">&times;</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', rowHTML);

        // Auto-masking untuk No. IC ahli keluarga baharu
        const newIcInput = container.querySelector(`#family_row_${familyIndex} .family-ic-mask`);
        if (newIcInput) {
            newIcInput.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 12) value = value.slice(0, 12);
                e.target.value = value;
            });
        }

        familyIndex++;
    }

    function removeFamilyRow(index) {
        const element = document.getElementById(`family_row_${index}`);
        if(element) element.remove();
    }

    /* LOGIK PENGHANTARAN / KUTIPAN BARU */
    function toggleDeliveryMethod() {
        const isPickup = document.getElementById('method_pickup').checked;
        const postSection = document.getElementById('post_section');
        const collectionTypeInput = document.getElementById('collection_type');

        const postInputs = postSection.querySelectorAll('input, select');

        if (isPickup) {
            postSection.classList.add('d-none');
            collectionTypeInput.value = 'HQ';
            postInputs.forEach(i => i.removeAttribute('required'));
        } else {
            postSection.classList.remove('d-none');
            updateCollectionType();
            postInputs.forEach(i => i.setAttribute('required', 'required'));
        }
    }

    function updateCollectionType() {
        const postZone = document.getElementById('post_zone').value;
        document.getElementById('collection_type').value = postZone;
    }

    function toggleSameAsApplicant() {
        const isSame = document.getElementById('same_as_applicant').checked;
        if (isSame) {
            document.getElementById('collector_name').value = document.getElementById('applicant_name').value;
            document.getElementById('collector_ic').value = document.getElementById('applicant_ic').value;
            document.getElementById('collector_email').value = document.getElementById('applicant_email').value;
            document.getElementById('collector_phone').value = document.getElementById('applicant_phone').value;

            // Trigger event input untuk periksa semula format emel
            document.getElementById('collector_email').dispatchEvent(new Event('input'));
        }
    }

    function syncCollectorData() {
        if (document.getElementById('same_as_applicant').checked) {
            toggleSameAsApplicant();
        }
    }
</script>
</body>
</html>