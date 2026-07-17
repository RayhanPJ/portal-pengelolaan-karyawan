<div class="row mb-4">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/employees" class="btn btn-light border btn-sm rounded-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <h4 class="fw-bold m-0 text-dark">Edit Data Karyawan</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-8 offset-lg-2">
        <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-user-pen text-primary mr-2"></i> Formulir Edit Karyawan</h5>
            </div>
            <div class="card-body p-4">
                <form action="/employees/edit/<?php echo $employee['id']; ?>" method="POST">
                    
                    <div class="row g-3 mb-4">
                        <!-- NIP -->
                        <div class="col-md-6">
                            <label for="nip" class="form-label small fw-semibold">Nomor Induk Pegawai (NIP) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nip" name="nip" value="<?php echo old('nip', $employee['nip']); ?>" placeholder="NIP..." required>
                        </div>
                        
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nama" name="nama" value="<?php echo old('nama', $employee['nama']); ?>" placeholder="Nama lengkap..." required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" class="form-control form-control-custom" id="email" name="email" value="<?php echo old('email', $employee['email']); ?>" placeholder="nama@email.com">
                        </div>
                        
                        <!-- No Telp -->
                        <div class="col-md-6">
                            <label for="no_telp" class="form-label small fw-semibold">Nomor Telepon</label>
                            <input type="text" class="form-control form-control-custom" id="no_telp" name="no_telp" value="<?php echo old('no_telp', $employee['no_telp']); ?>" placeholder="No. Telepon...">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Jenis Kelamin -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                            <?php $currentGender = old('jenis_kelamin', $employee['jenis_kelamin']); ?>
                            <div class="form-check form-check-inline mt-2">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="genderL" value="L" <?php echo $currentGender === 'L' ? 'checked' : ''; ?> required>
                                <label class="form-check-label" for="genderL">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="genderP" value="P" <?php echo $currentGender === 'P' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="genderP">Perempuan</label>
                            </div>
                        </div>
                        
                        <!-- Tanggal Lahir -->
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label small fw-semibold">Tanggal Lahir</label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo old('tanggal_lahir', $employee['tanggal_lahir']); ?>">
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="mb-4">
                        <label for="alamat" class="form-label small fw-semibold">Alamat Tinggal</label>
                        <textarea class="form-control form-control-custom" id="alamat" name="alamat" rows="3" placeholder="Alamat rumah..."><?php echo old('alamat', $employee['alamat']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="tanggal_masuk" class="form-label small fw-semibold">Tanggal Masuk Kerja <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-custom" id="tanggal_masuk" name="tanggal_masuk" value="<?php echo old('tanggal_masuk', $employee['tanggal_masuk']); ?>" required style="max-width: 300px;">
                    </div>

                    <!-- Read-Only Unit and Jabatan Area -->
                    <div class="border-top pt-4 mt-4">
                        <div class="alert alert-info border-0 rounded-3 d-flex align-items-start gap-3">
                            <i class="fa-solid fa-circle-info fs-5 mt-1 text-info"></i>
                            <div>
                                <h6 class="alert-heading fw-bold mb-1">Informasi Penugasan & Jabatan</h6>
                                <p class="mb-0 small">Field Unit Kerja dan Jabatan di bawah ini bersifat <strong>Read-Only</strong>. Untuk mengubah posisi/departemen pegawai, gunakan menu <strong>Rotasi Kerja</strong> atau <strong>Promosi Jabatan</strong> agar riwayat mutasi kepegawaian tercatat dengan baik.</p>
                            </div>
                        </div>
                        
                        <div class="row g-3">
                            <!-- Unit Kerja (Read Only) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Unit Kerja Saat Ini</label>
                                <input type="text" class="form-control bg-light border-0" value="<?php echo esc($employee['nama_unit']); ?>" disabled>
                            </div>

                            <!-- Jabatan (Read Only) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Jabatan Saat Ini</label>
                                <input type="text" class="form-control bg-light border-0" value="<?php echo esc($employee['nama_jabatan']); ?> (Level <?php echo esc($employee['level_jabatan']); ?>)" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
                        <a href="/employees" class="btn btn-light-custom">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Perbarui Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
