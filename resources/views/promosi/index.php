<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="fw-bold m-0 text-dark"><i class="fa-solid fa-award text-success mr-2"></i> Riwayat Promosi Jabatan</h4>
            <a href="/promosi/create" class="btn-success-custom">
                <i class="fa-solid fa-plus mr-2"></i> Input Promosi Baru
            </a>
        </div>
    </div>
</div>

<!-- Search Card -->
<div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="/promosi" method="GET" class="row g-3">
            <div class="col-md-8">
                <label for="search" class="form-label small fw-semibold">Cari Nama / NIP Karyawan</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control form-control-custom border-start-0 ps-0" id="search" name="search" value="<?php echo esc($search); ?>" placeholder="Masukkan nama atau NIP karyawan...">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label d-block text-transparent" style="user-select: none;">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success-custom flex-grow-1">
                        <i class="fa-solid fa-filter mr-2"></i> Cari
                    </button>
                    <?php if (!empty($search)): ?>
                        <a href="/promosi" class="btn btn-light-custom">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Logs Table Card -->
<div class="card border-0 bg-white shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th style="width: 140px;">Tanggal Promosi</th>
                        <th>Jabatan Asal</th>
                        <th>Jabatan Tujuan</th>
                        <th>Keterangan</th>
                        <th style="width: 180px;">Diinput Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fa-solid fa-clock-rotate-left fs-1 d-block mb-3 text-black-50"></i>
                                Belum ada riwayat transaksi promosi/mutasi jabatan pegawai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($promotions as $prom): ?>
                            <tr>
                                <td>
                                    <a href="/employees/show/<?php echo $prom['employee_id']; ?>" class="text-decoration-none fw-bold text-dark">
                                        <?php echo esc($prom['employee_name']); ?>
                                    </a>
                                    <div class="text-muted small">NIP: <?php echo esc($prom['employee_nip']); ?></div>
                                </td>
                                <td class="fw-semibold text-secondary"><?php echo formatDate($prom['tanggal_promosi']); ?></td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary badge-custom">
                                        <?php echo esc($prom['jabatan_asal_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success badge-custom">
                                        <i class="fa-solid fa-circle-arrow-up mr-1"></i> <?php echo esc($prom['jabatan_tujuan_name']); ?>
                                    </span>
                                </td>
                                <td class="small text-muted" style="max-width: 250px;"><?php echo esc($prom['keterangan'] ?: '-'); ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?php echo esc($prom['admin_name']); ?></div>
                                    <span class="text-muted small"><?php echo formatDateTime($prom['created_at']); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-transparent border-top p-4">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-end mb-0 gap-1">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link border-0 rounded-2" href="/promosi?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $page === $i ? 'active' : ''; ?>">
                            <a class="page-link border-0 rounded-2 <?php echo $page === $i ? 'btn-success text-white' : ''; ?>" href="/promosi?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link border-0 rounded-2" href="/promosi?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
