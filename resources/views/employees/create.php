<div class="row mb-4">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/employees" class="btn btn-light border btn-sm rounded-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <h4 class="fw-bold m-0 text-dark">Tambah Karyawan Baru</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-address-card text-primary mr-2"></i> Formulir Data Pegawai</h5>
            </div>
            <div class="card-body p-4">
                <form action="/employees/create" method="POST">
                    
                    <div class="row g-3 mb-4">
                        <!-- NIP -->
                        <div class="col-md-6">
                            <label for="nip" class="form-label small fw-semibold">Nomor Induk Pegawai (NIP) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nip" name="nip" value="<?php echo old('nip'); ?>" placeholder="Contoh: NIP2026001" required>
                        </div>
                        
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nama" name="nama" value="<?php echo old('nama'); ?>" placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" class="form-control form-control-custom" id="email" name="email" value="<?php echo old('email'); ?>" placeholder="nama@email.com">
                        </div>
                        
                        <!-- No Telp -->
                        <div class="col-md-6">
                            <label for="no_telp" class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" class="form-control form-control-custom" id="no_telp" name="no_telp" value="<?php echo old('no_telp'); ?>" placeholder="Contoh: 081234567890">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Jenis Kelamin -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="genderL" value="L" <?php echo old('jenis_kelamin') === 'L' ? 'checked' : ''; ?> required>
                                <label class="form-check-label" for="genderL">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="genderP" value="P" <?php echo old('jenis_kelamin') === 'P' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="genderP">Perempuan</label>
                            </div>
                        </div>
                        
                        <!-- Tanggal Lahir -->
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label small fw-semibold">Tanggal Lahir</label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo old('tanggal_lahir'); ?>">
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="mb-4">
                        <label for="alamat" class="form-label small fw-semibold">Alamat Tinggal</label>
                        <textarea class="form-control form-control-custom" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap rumah..."><?php echo old('alamat'); ?></textarea>
                    </div>

                    <div class="row g-3 mb-4 border-top pt-4">
                        <!-- Tanggal Masuk -->
                        <div class="col-md-4">
                            <label for="tanggal_masuk" class="form-label small fw-semibold">Tanggal Masuk Kerja <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_masuk" name="tanggal_masuk" value="<?php echo old('tanggal_masuk', date('Y-m-d')); ?>" required>
                        </div>
                        
                        <!-- Unit Kerja Awal -->
                        <div class="col-md-4">
                            <label for="unit_kerja_id" class="form-label small fw-semibold">Unit Kerja Awal <span class="text-danger">*</span></label>
                            <select class="form-select form-select-custom" id="unit_kerja_id" name="unit_kerja_id" required>
                                <option value="" disabled selected>-- Pilih Unit Kerja --</option>
                                <?php foreach ($units as $unit): ?>
                                    <option value="<?php echo $unit['id']; ?>" <?php echo (int)old('unit_kerja_id') === (int)$unit['id'] ? 'selected' : ''; ?>>
                                        <?php echo esc($unit['nama_unit']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Jabatan Awal -->
                        <div class="col-md-4">
                            <label for="jabatan_id" class="form-label small fw-semibold">Jabatan Awal <span class="text-danger">*</span></label>
                            <select class="form-select form-select-custom" id="jabatan_id" name="jabatan_id" required>
                                <option value="" disabled selected>-- Pilih Jabatan --</option>
                                <?php foreach ($jabatans as $jab): ?>
                                    <option value="<?php echo $jab['id']; ?>" <?php echo (int)old('jabatan_id') === (int)$jab['id'] ? 'selected' : ''; ?>>
                                        <?php echo esc($jab['nama_jabatan']); ?> (Level <?php echo esc($jab['level']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <button type="reset" class="btn btn-light-custom">Reset</button>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Data Karyawan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
