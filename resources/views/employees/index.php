<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="fw-bold m-0 text-dark"><i class="fa-solid fa-users text-primary mr-2"></i> Pengelolaan Data Karyawan</h4>
            <a href="/employees/create" class="btn btn-primary-custom">
                <i class="fa-solid fa-user-plus mr-2"></i> Tambah Karyawan
            </a>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card border-0 bg-white shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form action="/employees" method="GET" class="row g-3">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold">Cari Nama / NIP</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control form-control-custom border-start-0 ps-0" id="search" name="search" value="<?php echo esc($search); ?>" placeholder="Masukkan nama atau NIP...">
                </div>
            </div>
            
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status Kepegawaian</label>
                <select class="form-select form-select-custom" id="status" name="status">
                    <option value="aktif" <?php echo $status === 'aktif' ? 'selected' : ''; ?>>Aktif (Default)</option>
                    <option value="nonaktif" <?php echo $status === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif (Soft Deleted)</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label d-block text-transparent" style="user-select: none;">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom px-4 flex-grow-1">
                        <i class="fa-solid fa-filter mr-2"></i> Filter
                    </button>
                    <?php if (!empty($search) || $status !== 'aktif'): ?>
                        <a href="/employees" class="btn btn-light-custom">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Data Table Card -->
<div class="card border-0 bg-white shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th style="width: 80px;">NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Gender</th>
                        <th>Unit Kerja (Saat Ini)</th>
                        <th>Jabatan (Saat Ini)</th>
                        <th>Status</th>
                        <th style="width: 240px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-solid fa-users-slash fs-1 d-block mb-3 text-black-50"></i>
                                Tidak ada data karyawan yang cocok dengan kriteria pencarian.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td class="fw-semibold text-primary"><?php echo esc($emp['nip']); ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo esc($emp['nama']); ?></div>
                                    <span class="text-muted small"><?php echo esc($emp['email'] ?: 'No email'); ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $emp['jenis_kelamin'] === 'L' ? 'bg-info bg-opacity-10 text-info' : 'bg-danger bg-opacity-10 text-danger'; ?> badge-custom">
                                        <?php echo $emp['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo esc($emp['nama_unit']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?php echo esc($emp['nama_jabatan']); ?></div>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary small">Level: <?php echo esc($emp['level_jabatan']); ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php echo $emp['status'] === 'aktif' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'; ?> badge-custom">
                                        <?php echo ucfirst(esc($emp['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Show Detail -->
                                        <a href="/employees/show/<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-info border-0 rounded-2" title="Detail Riwayat & Profil">
                                            <i class="fa-solid fa-eye"></i> Detail
                                        </a>
                                        
                                        <?php if ($emp['status'] === 'aktif'): ?>
                                            <!-- Edit (Only for Active Employees) -->
                                            <a href="/employees/edit/<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-primary border-0 rounded-2" title="Edit Profil">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            <!-- Soft Delete -->
                                            <a href="/employees/delete/<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-danger border-0 rounded-2" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan karyawan <?php echo esc(addslashes($emp['nama'])); ?>?');" title="Nonaktifkan (Soft Delete)">
                                                <i class="fa-solid fa-user-xmark"></i> Hapus
                                            </a>
                                        <?php else: ?>
                                            <!-- Restore (For Inactive Employees) -->
                                            <a href="/employees/restore/<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-success border-0 rounded-2" onclick="return confirm('Apakah Anda yakin ingin mengaktifkan kembali karyawan <?php echo esc(addslashes($emp['nama'])); ?>?');" title="Aktifkan Kembali">
                                                <i class="fa-solid fa-user-check"></i> Aktifkan
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination Footer -->
    <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-transparent border-top p-4">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-end mb-0 gap-1">
                    <!-- Previous Page -->
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link border-0 rounded-2" href="/employees?search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>&page=<?php echo $page - 1; ?>" tabindex="-1">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    </li>
                    
                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $page === $i ? 'active' : ''; ?>">
                            <a class="page-link border-0 rounded-2 <?php echo $page === $i ? 'btn-primary-custom' : ''; ?>" href="/employees?search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>&page=<?php echo $i; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <!-- Next Page -->
                    <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                        <a class="page-link border-0 rounded-2" href="/employees?search=<?php echo urlencode($search); ?>&status=<?php echo $status; ?>&page=<?php echo $page + 1; ?>">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php endif; ?>
</div>
