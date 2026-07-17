<div class="row mb-4">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/promosi" class="btn btn-light border btn-sm rounded-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <h4 class="fw-bold m-0 text-dark">Input Promosi / Mutasi Jabatan</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-award text-success mr-2"></i> Formulir Promosi Jabatan</h5>
            </div>
            <div class="card-body p-4">
                <form action="/promosi/create" method="POST" onsubmit="return validatePromotionForm()">
                    
                    <!-- Select Employee -->
                    <div class="mb-4">
                        <label for="employee_id" class="form-label small fw-semibold">Pilih Karyawan <span class="text-danger">*</span></label>
                        <select class="form-select form-select-custom" id="employee_id" name="employee_id" onchange="handleEmployeeChange()" required>
                            <option value="" disabled <?php echo !$preSelectedEmployee ? 'selected' : ''; ?>>-- Pilih Karyawan Aktif --</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" 
                                        data-jabatan-id="<?php echo $emp['jabatan_id']; ?>" 
                                        data-jabatan-name="<?php echo esc($emp['nama_jabatan']); ?>"
                                        data-jabatan-level="<?php echo esc($emp['level_jabatan']); ?>"
                                        <?php echo ($preSelectedEmployee && (int)$preSelectedEmployee['id'] === (int)$emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo esc($emp['nama']); ?> (NIP: <?php echo esc($emp['nip']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Current Jabatan (Read Only) -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-muted">Jabatan Asal (Saat Ini)</label>
                            <input type="text" class="form-control bg-light border-0" id="jabatan_asal_name" placeholder="Pilih karyawan terlebih dahulu..." readonly>
                            <input type="hidden" id="jabatan_asal_id">
                            <input type="hidden" id="jabatan_asal_level">
                        </div>

                        <!-- Target Jabatan -->
                        <div class="col-md-6">
                            <label for="jabatan_tujuan_id" class="form-label small fw-semibold">Jabatan Tujuan <span class="text-danger">*</span></label>
                            <select class="form-select form-select-custom" id="jabatan_tujuan_id" name="jabatan_tujuan_id" onchange="handleJabatanChange()" required>
                                <option value="" disabled selected>-- Pilih Jabatan Tujuan --</option>
                                <?php foreach ($jabatans as $jab): ?>
                                    <option value="<?php echo $jab['id']; ?>" data-level="<?php echo esc($jab['level']); ?>">
                                        <?php echo esc($jab['nama_jabatan']); ?> (Level/Tingkat <?php echo esc($jab['level']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Warning Alerts Container -->
                    <div id="demotion-warning" class="alert alert-warning border-0 rounded-3 d-none mb-4 small">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i>
                        <strong>Perhatian:</strong> Jabatan tujuan memiliki tingkat hierarki/level yang sama atau <strong>lebih rendah</strong> dari jabatan saat ini.
                    </div>

                    <div id="validation-warning" class="alert alert-danger border-0 rounded-3 d-none mb-4 small">
                        <i class="fa-solid fa-circle-xmark mr-2"></i> <span id="warning-text"></span>
                    </div>

                    <!-- Date of Promotion -->
                    <div class="mb-4">
                        <label for="tanggal_promosi" class="form-label small fw-semibold">Tanggal Efektif Jabatan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-custom" id="tanggal_promosi" name="tanggal_promosi" value="<?php echo old('tanggal_promosi', date('Y-m-d')); ?>" required style="max-width: 300px;">
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label small fw-semibold">Keterangan / Deskripsi Promosi</label>
                        <textarea class="form-control form-control-custom" id="keterangan" name="keterangan" rows="3" placeholder="Masukkan detail perubahan jabatan (misal: Surat Keputusan, alasan kenaikan jabatan, dll)..."><?php echo old('keterangan'); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="button" class="btn btn-light-custom" onclick="window.history.back()">Batal</button>
                        <button type="submit" class="btn btn-success-custom">
                            <i class="fa-solid fa-award mr-2"></i> Proses Jabatan Pegawai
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
        
        const jabAsalIdInput = document.getElementById('jabatan_asal_id');
        const jabAsalNameInput = document.getElementById('jabatan_asal_name');
        const jabAsalLevelInput = document.getElementById('jabatan_asal_level');
        
        // Hide warnings
        document.getElementById('validation-warning').classList.add('d-none');
        document.getElementById('demotion-warning').classList.add('d-none');

        if (selectedOption && selectedOption.value) {
            const jabId = selectedOption.getAttribute('data-jabatan-id');
            const jabName = selectedOption.getAttribute('data-jabatan-name');
            const jabLevel = selectedOption.getAttribute('data-jabatan-level');
            
            jabAsalIdInput.value = jabId;
            jabAsalNameInput.value = jabName + ' (Level ' + jabLevel + ')';
            jabAsalLevelInput.value = jabLevel;
            
            // Check warnings again with new employee
            handleJabatanChange();
        } else {
            jabAsalIdInput.value = '';
            jabAsalNameInput.value = '';
            jabAsalLevelInput.value = '';
        }
    }

    function handleJabatanChange() {
        const jabAsalLevel = document.getElementById('jabatan_asal_level').value;
        const targetSelect = document.getElementById('jabatan_tujuan_id');
        const selectedOption = targetSelect.options[targetSelect.selectedIndex];
        const demotionWarning = document.getElementById('demotion-warning');
        const validationWarning = document.getElementById('validation-warning');

        validationWarning.classList.add('d-none');
        demotionWarning.classList.add('d-none');

        if (jabAsalLevel && selectedOption && selectedOption.value) {
            const targetLevel = selectedOption.getAttribute('data-level');
            
            // Check if level is lower or equal
            if (parseInt(targetLevel) <= parseInt(jabAsalLevel)) {
                demotionWarning.classList.remove('d-none');
            }
        }
    }

    function validatePromotionForm() {
        const jabAsalId = document.getElementById('jabatan_asal_id').value;
        const jabTujuanId = document.getElementById('jabatan_tujuan_id').value;
        const warningDiv = document.getElementById('validation-warning');
        const warningText = document.getElementById('warning-text');

        if (jabAsalId && jabTujuanId && parseInt(jabAsalId) === parseInt(jabTujuanId)) {
            warningText.innerText = 'Jabatan tujuan tidak boleh sama dengan jabatan asal saat ini.';
            warningDiv.classList.remove('d-none');
            // Hide demotion warning when it is a blocking validation error
            document.getElementById('demotion-warning').classList.add('d-none');
            return false;
        }
        return true;
    }

    // Trigger on load for pre-selected employee
    document.addEventListener("DOMContentLoaded", function() {
        handleEmployeeChange();
    });
</script>
