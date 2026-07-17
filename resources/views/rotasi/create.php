<div class="row mb-4">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/rotasi" class="btn btn-light border btn-sm rounded-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <h4 class="fw-bold m-0 text-dark">Input Rotasi Unit Kerja</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-shuffle text-primary mr-2"></i> Formulir Rotasi Kepegawaian</h5>
            </div>
            <div class="card-body p-4">
                <form action="/rotasi/create" method="POST" onsubmit="return validateRotationForm()">
                    
                    <!-- Select Employee -->
                    <div class="mb-4">
                        <label for="employee_id" class="form-label small fw-semibold">Pilih Karyawan <span class="text-danger">*</span></label>
                        <select class="form-select form-select-custom" id="employee_id" name="employee_id" onchange="handleEmployeeChange()" required>
                            <option value="" disabled <?php echo !$preSelectedEmployee ? 'selected' : ''; ?>>-- Pilih Karyawan Aktif --</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" 
                                        data-unit-id="<?php echo $emp['unit_kerja_id']; ?>" 
                                        data-unit-name="<?php echo esc($emp['nama_unit']); ?>"
                                        <?php echo ($preSelectedEmployee && (int)$preSelectedEmployee['id'] === (int)$emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo esc($emp['nama']); ?> (NIP: <?php echo esc($emp['nip']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Current Unit Kerja (Read Only) -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Unit Kerja Asal (Saat Ini)</label>
                            <input type="text" class="form-control bg-light border-0" id="unit_kerja_asal_name" placeholder="Pilih karyawan terlebih dahulu..." readonly>
                            <input type="hidden" id="unit_kerja_asal_id">
                        </div>

                        <!-- Target Unit Kerja -->
                        <div class="col-md-6">
                            <label for="unit_kerja_tujuan_id" class="form-label small fw-semibold">Unit Kerja Tujuan <span class="text-danger">*</span></label>
                            <select class="form-select form-select-custom" id="unit_kerja_tujuan_id" name="unit_kerja_tujuan_id" required>
                                <option value="" disabled selected>-- Pilih Unit Tujuan --</option>
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?php echo $unit['id']; ?>">
                                        <?php echo esc($unit['nama_unit']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Date of Rotation -->
                    <div class="mb-4">
                        <label for="tanggal_rotasi" class="form-label small fw-semibold">Tanggal Efektif Rotasi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-custom" id="tanggal_rotasi" name="tanggal_rotasi" value="<?php echo old('tanggal_rotasi', date('Y-m-d')); ?>" required style="max-width: 300px;">
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label small fw-semibold">Keterangan / Alasan Rotasi</label>
                        <textarea class="form-control form-control-custom" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan alasan dilakukannya rotasi unit kerja pegawai ini..."><?php echo old('keterangan'); ?></textarea>
                    </div>

                    <!-- Warn alerts -->
                    <div id="validation-warning" class="alert alert-danger border-0 rounded-3 d-none mb-4 small">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i> <span id="warning-text"></span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="button" class="btn btn-light border px-4" onclick="window.history.back()">Batal</button>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fa-solid fa-shuffle mr-2"></i> Proses Rotasi Pegawai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function handleEmployeeChange() {
        const employeeSelect = document.getElementById('employee_id');
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        
        const unitAsalIdInput = document.getElementById('unit_kerja_asal_id');
        const unitAsalNameInput = document.getElementById('unit_kerja_asal_name');
        const warningDiv = document.getElementById('validation-warning');
        
        warningDiv.classList.add('d-none'); // Hide previous warnings

        if (selectedOption && selectedOption.value) {
            const unitId = selectedOption.getAttribute('data-unit-id');
            const unitName = selectedOption.getAttribute('data-unit-name');
            
            unitAsalIdInput.value = unitId;
            unitAsalNameInput.value = unitName;
        } else {
            unitAsalIdInput.value = '';
            unitAsalNameInput.value = '';
        }
    }

    function validateRotationForm() {
        const unitAsalId = document.getElementById('unit_kerja_asal_id').value;
        const unitTujuanId = document.getElementById('unit_kerja_tujuan_id').value;
        const warningDiv = document.getElementById('validation-warning');
        const warningText = document.getElementById('warning-text');

        if (unitAsalId && unitTujuanId && parseInt(unitAsalId) === parseInt(unitTujuanId)) {
            warningText.innerText = 'Unit kerja tujuan tidak boleh sama dengan unit kerja asal saat ini.';
            warningDiv.classList.remove('d-none');
            return false;
        }
        return true;
    }

    // Trigger on load for pre-selected employee
    document.addEventListener("DOMContentLoaded", function() {
        handleEmployeeChange();
    });
</script>
