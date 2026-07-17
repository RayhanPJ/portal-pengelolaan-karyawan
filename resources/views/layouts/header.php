<?php
use App\Core\Session;
$adminName = Session::get('nama', 'Administrator');
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light navbar-custom">
    <div class="container-fluid p-0">
        <!-- Sidebar Toggle -->
        <button class="btn btn-light border-0 mr-3" id="menu-toggle">
            <i class="fa-solid fa-bars fs-5"></i>
        </button>
        
        <h5 class="m-0 font-weight-bold d-none d-md-block text-secondary">
            Sistem Informasi Pengelolaan Karyawan
        </h5>
        
        <div class="ml-auto d-flex align-items-center">
            <!-- User Dropdown Menu -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center gap-2 p-0 text-dark border-0" type="button" id="userMenu" data-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-placeholder" style="width: 34px; height: 34px; font-size: 0.9rem; border-radius: 50%;">
                        <?php echo strtoupper(substr($adminName, 0, 1)); ?>
                    </div>
                    <span class="d-none d-sm-inline fw-semibold text-secondary">
                        <?php echo esc($adminName); ?>
                    </span>
                </button>
                <div class="dropdown-menu dropdown-menu-right border-0 shadow mt-2 py-2" style="border-radius: 12px; min-width: 180px;" aria-labelledby="userMenu">
                    <span class="dropdown-item-text text-muted small">Masuk sebagai: <strong>Admin</strong></span>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" href="/logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
