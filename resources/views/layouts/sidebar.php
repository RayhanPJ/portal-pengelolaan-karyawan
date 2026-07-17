<div class="border-end d-flex flex-column" id="sidebar-wrapper">
    <!-- Brand / Title -->
    <div class="sidebar-heading text-white border-bottom border-secondary border-opacity-25">
        <i class="fa-solid fa-building-user mr-2 text-info"></i><span>Portal Pegawai</span>
    </div>
    
    <!-- Navigation List -->
    <div class="list-group list-group-flush flex-grow-1 py-3">
        <a href="/" class="list-group-item list-group-item-action <?php echo isActiveNav('/'); ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="/employees" class="list-group-item list-group-item-action <?php echo isActiveNav('/employees'); ?>">
            <i class="fa-solid fa-users"></i> Data Karyawan
        </a>
        <a href="/rotasi" class="list-group-item list-group-item-action <?php echo isActiveNav('/rotasi'); ?>">
            <i class="fa-solid fa-shuffle"></i> Rotasi Kerja
        </a>
        <a href="/promosi" class="list-group-item list-group-item-action <?php echo isActiveNav('/promosi'); ?>">
            <i class="fa-solid fa-award"></i> Promosi Jabatan
        </a>
    </div>
    
    <!-- Environment / App metadata -->
    <div class="p-3 border-top border-secondary border-opacity-25 mt-auto">
        <div class="d-flex align-items-center gap-2 text-white text-opacity-50 small">
            <i class="fa-solid fa-code-branch text-info"></i>
            <span>Env: <strong><?php echo esc(getenv('APP_ENV') ?: 'local'); ?></strong></span>
        </div>
    </div>
</div>
