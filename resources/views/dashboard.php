<?php
use App\Core\Session;
$adminName = Session::get('nama', 'Administrator');
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 bg-white p-4 shadow-sm rounded-4">
            <div class="d-md-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold mb-1 text-dark">Halo, <?php echo esc($adminName); ?>!</h3>
                    <p class="text-muted mb-0">Selamat datang di portal pengelolaan kepegawaian. Berikut ringkasan data hari ini.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="/employees/create" class="btn btn-primary-custom">
                        <i class="fa-solid fa-plus mr-2"></i> Tambah Karyawan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Widgets Row -->
<div class="row g-4 mb-4">
    <!-- Active Employees Widget -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 card-widget-primary shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-semibold small mb-1">Pegawai Aktif</h6>
                    <h2 class="fw-bold text-white mb-0"><?php echo esc($stats['total_aktif']); ?></h2>
                </div>
                <div class="widget-icon-wrapper text-white">
                    <i class="fa-solid fa-user-check fs-4"></i>
                </div>
            </div>
            <div class="mt-3 text-white-50 small">
                <a href="/employees?status=aktif" class="text-white text-decoration-none d-flex align-items-center gap-1">
                    Lihat daftar <i class="fa-solid fa-arrow-right fs-12"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Inactive Employees Widget -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 card-widget-warning shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-semibold small mb-1">Pegawai Non-Aktif</h6>
                    <h2 class="fw-bold text-white mb-0"><?php echo esc($stats['total_nonaktif']); ?></h2>
                </div>
                <div class="widget-icon-wrapper text-white">
                    <i class="fa-solid fa-user-slash fs-4"></i>
                </div>
            </div>
            <div class="mt-3 text-white-50 small">
                <a href="/employees?status=nonaktif" class="text-white text-decoration-none d-flex align-items-center gap-1">
                    Lihat daftar <i class="fa-solid fa-arrow-right fs-12"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Work Units Widget -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 card-widget-info shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-semibold small mb-1">Unit Kerja</h6>
                    <h2 class="fw-bold text-white mb-0"><?php echo esc($stats['total_unit']); ?></h2>
                </div>
                <div class="widget-icon-wrapper text-white">
                    <i class="fa-solid fa-sitemap fs-4"></i>
                </div>
            </div>
            <div class="mt-3 text-white-50 small">
                <span class="text-white">Master data unit kerja</span>
            </div>
        </div>
    </div>

    <!-- Job Positions Widget -->
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 card-widget-success shadow-sm rounded-4 h-100 p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 text-uppercase fw-semibold small mb-1">Jabatan Master</h6>
                    <h2 class="fw-bold text-white mb-0"><?php echo esc($stats['total_jabatan']); ?></h2>
                </div>
                <div class="widget-icon-wrapper text-white">
                    <i class="fa-solid fa-briefcase fs-4"></i>
                </div>
            </div>
            <div class="mt-3 text-white-50 small">
                <span class="text-white">Hierarki tingkatan jabatan</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Rotations Table -->
    <div class="col-xl-6">
        <div class="card border-0 bg-white shadow-sm rounded-4">
            <div class="card-header card-header-custom d-flex align-items-center justify-content-between">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-shuffle text-primary mr-2"></i> Rotasi Terkini</h5>
                <a href="/rotasi/create" class="btn btn-sm btn-outline-primary border-0 rounded-3">
                    <i class="fa-solid fa-plus"></i> Input Rotasi
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Pegawai</th>
                                <th>Tanggal</th>
                                <th>Rotasi Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentRotations)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data rotasi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentRotations as $rot): ?>
                                    <tr>
                                        <td>
                                            <a href="/employees/show/<?php echo $rot['employee_id']; ?>" class="text-decoration-none fw-semibold text-dark">
                                                <?php echo esc($rot['employee_name']); ?>
                                            </a>
                                            <div class="text-muted small">NIP: <?php echo esc($rot['employee_nip']); ?></div>
                                        </td>
                                        <td><?php echo formatDate($rot['tanggal_rotasi']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo esc($rot['unit_asal_name']); ?></span>
                                            <i class="fa-solid fa-arrow-right text-muted mx-1 fs-12"></i>
                                            <span class="badge bg-primary bg-opacity-10 text-primary"><?php echo esc($rot['unit_tujuan_name']); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-center py-3">
                <a href="/rotasi" class="text-primary text-decoration-none fw-semibold small">
                    Lihat Semua Riwayat Rotasi <i class="fa-solid fa-angles-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Promotions Table -->
    <div class="col-xl-6">
        <div class="card border-0 bg-white shadow-sm rounded-4">
            <div class="card-header card-header-custom d-flex align-items-center justify-content-between">
                <h5 class="m-0 fw-bold text-dark"><i class="fa-solid fa-award text-success mr-2"></i> Promosi Terkini</h5>
                <a href="/promosi/create" class="btn btn-sm btn-outline-success border-0 rounded-3">
                    <i class="fa-solid fa-plus"></i> Input Promosi
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Pegawai</th>
                                <th>Tanggal</th>
                                <th>Perubahan Jabatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentPromotions)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Belum ada data promosi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentPromotions as $prom): ?>
                                    <tr>
                                        <td>
                                            <a href="/employees/show/<?php echo $prom['employee_id']; ?>" class="text-decoration-none fw-semibold text-dark">
                                                <?php echo esc($prom['employee_name']); ?>
                                            </a>
                                            <div class="text-muted small">NIP: <?php echo esc($prom['employee_nip']); ?></div>
                                        </td>
                                        <td><?php echo formatDate($prom['tanggal_promosi']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo esc($prom['jabatan_asal_name']); ?></span>
                                            <i class="fa-solid fa-arrow-right text-muted mx-1 fs-12"></i>
                                            <span class="badge bg-success bg-opacity-10 text-success"><?php echo esc($prom['jabatan_tujuan_name']); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-center py-3">
                <a href="/promosi" class="text-success text-decoration-none fw-semibold small">
                    Lihat Semua Riwayat Promosi <i class="fa-solid fa-angles-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
