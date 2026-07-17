<div class="row mb-4">
    <div class="col-12">
        <div class="d-md-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <a href="/employees" class="btn btn-light border btn-sm rounded-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                <h4 class="fw-bold m-0 text-dark">Profil Karyawan: <?php echo esc($employee['nama']); ?></h4>
            </div>
            
            <?php if ($employee['status'] === 'aktif'): ?>
                <!-- Quick Actions for Active Employees -->
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="/rotasi/create?employee_id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-outline-primary py-2 rounded-3 fw-semibold">
                        <i class="fa-solid fa-shuffle mr-1"></i> Rotasi Unit
                    </a>
                    <a href="/promosi/create?employee_id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-outline-success py-2 rounded-3 fw-semibold">
                        <i class="fa-solid fa-award mr-1"></i> Promosi Jabatan
                    </a>
                    <a href="/employees/edit/<?php echo $employee['id']; ?>" class="btn btn-sm btn-light border py-2 rounded-3 fw-semibold">
                        <i class="fa-solid fa-user-pen mr-1"></i> Edit Profil
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Card (Left column) -->
    <div class="col-lg-4">
        <div class="card border-0 bg-white shadow-sm rounded-4 h-100">
            <div class="card-body p-4 text-center">
                <!-- Avatar placeholder -->
                <div class="avatar-placeholder mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2.2rem;">
                    <?php echo strtoupper(substr($employee['nama'], 0, 1)); ?>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?php echo esc($employee['nama']); ?></h5>
                <span class="badge <?php echo $employee['status'] === 'aktif' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'; ?> badge-custom mb-4">
                    Karyawan <?php echo ucfirst(esc($employee['status'])); ?>
                </span>
                
                <hr class="my-4 border-slate-200">
                
                <!-- Metadata details -->
                <div class="text-start">
                    <div class="mb-3">
                        <span class="text-muted small d-block">NIP (Nomor Induk Pegawai)</span>
                        <span class="fw-bold text-dark"><?php echo esc($employee['nip']); ?></span>
                    </div>
                    
                    <div class="mb-3">
                        <span class="text-muted small d-block">Unit Kerja Saat Ini</span>
                        <span class="fw-semibold text-primary"><i class="fa-solid fa-sitemap mr-2 fs-14"></i> <?php echo esc($employee['nama_unit']); ?></span>
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Jabatan Saat Ini</span>
                        <span class="fw-semibold text-success"><i class="fa-solid fa-briefcase mr-2 fs-14"></i> <?php echo esc($employee['nama_jabatan']); ?> <span class="badge bg-light text-secondary border small">Lvl <?php echo esc($employee['level_jabatan']); ?></span></span>
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Jenis Kelamin</span>
                        <span class="fw-semibold text-dark"><?php echo $employee['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?></span>
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Kontak Pegawai</span>
                        <span class="fw-semibold text-dark mb-1 d-block"><i class="fa-solid fa-envelope mr-2 text-muted"></i> <?php echo esc($employee['email'] ?: '-'); ?></span>
                        <span class="fw-semibold text-dark d-block"><i class="fa-solid fa-phone mr-2 text-muted"></i> <?php echo esc($employee['no_telp'] ?: '-'); ?></span>
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Tanggal Lahir</span>
                        <span class="fw-semibold text-dark"><?php echo formatDate($employee['tanggal_lahir']); ?></span>
                    </div>

                    <div class="mb-3">
                        <span class="text-muted small d-block">Mulai Masuk Kerja</span>
                        <span class="fw-semibold text-dark"><i class="fa-regular fa-calendar-check mr-2 text-muted"></i> <?php echo formatDate($employee['tanggal_masuk']); ?></span>
                    </div>

                    <div class="mb-0">
                        <span class="text-muted small d-block">Alamat Rumah</span>
                        <span class="fw-semibold text-dark d-block" style="font-size: 0.95rem; line-height: 1.4;"><?php echo nl2br(esc($employee['alamat'] ?: '-')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Timelines (Right column) -->
    <div class="col-lg-8">
        <!-- Rotations History Card -->
        <div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-shuffle text-primary mr-2"></i> Riwayat Rotasi Unit Kerja</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th style="width: 140px;">Tanggal Rotasi</th>
                                <th>Unit Kerja Asal</th>
                                <th>Unit Kerja Tujuan</th>
                                <th>Keterangan</th>
                                <th style="width: 150px;">Diinput Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($historyRotasi)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat rotasi untuk pegawai ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($historyRotasi as $rot): ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo formatDate($rot['tanggal_rotasi']); ?></td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo esc($rot['unit_asal_name']); ?></span></td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary"><?php echo esc($rot['unit_tujuan_name']); ?></span></td>
                                        <td class="small text-muted"><?php echo esc($rot['keterangan'] ?: '-'); ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;"><?php echo esc($rot['admin_name']); ?></div>
                                            <span class="text-muted" style="font-size: 0.75rem;"><?php echo formatDateTime($rot['created_at']); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Promotions History Card -->
        <div class="card border-0 bg-white shadow-sm rounded-4">
            <div class="card-header card-header-custom">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-award text-success mr-2"></i> Riwayat Promosi Jabatan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th style="width: 140px;">Tanggal Promosi</th>
                                <th>Jabatan Asal</th>
                                <th>Jabatan Tujuan</th>
                                <th>Keterangan</th>
                                <th style="width: 150px;">Diinput Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($historyPromosi)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat promosi untuk pegawai ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($historyPromosi as $prom): ?>
                                    <tr>
                                        <td class="fw-semibold"><?php echo formatDate($prom['tanggal_promosi']); ?></td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo esc($prom['jabatan_asal_name']); ?></span></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success"><?php echo esc($prom['jabatan_tujuan_name']); ?></span></td>
                                        <td class="small text-muted"><?php echo esc($prom['keterangan'] ?: '-'); ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;"><?php echo esc($prom['admin_name']); ?></div>
                                            <span class="text-muted" style="font-size: 0.75rem;"><?php echo formatDateTime($prom['created_at']); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
