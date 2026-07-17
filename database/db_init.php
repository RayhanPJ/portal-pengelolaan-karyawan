<?php

// Check if running from CLI
if (php_sapi_name() !== 'cli') {
    die("Script ini hanya dapat dijalankan melalui Command Line (CLI).\n");
}

require_once __DIR__ . '/../app/Helpers/functions.php';
loadEnv(__DIR__ . '/../.env');

// Simple standalone PSR-4 Autoloader
spl_autoload_register(function ($class) {
    // Autoload App\
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) === 0) {
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }

    // Autoload Database\
    $prefixDb = 'Database\\';
    $base_dirDb = __DIR__ . '/../database/';
    $lenDb = strlen($prefixDb);
    if (strncmp($prefixDb, $class, $lenDb) === 0) {
        $relative_class = substr($class, $lenDb);
        // Split by backslash to convert directories to lowercase
        $parts = explode('\\', $relative_class);
        $file_name = array_pop($parts); // e.g. UserSeeder
        $sub_dirs = array_map('strtolower', $parts); // e.g. ['seeders']
        
        $sub_path = empty($sub_dirs) ? '' : implode('/', $sub_dirs) . '/';
        $file = $base_dirDb . $sub_path . $file_name . '.php';
        
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

use App\Config\Database;

try {
    echo "Menghubungkan ke database...\n";
    $db = Database::connect();
    
    echo "Menghapus tabel yang ada (jika ada)...\n";
    $dropTablesSql = "
        DROP TABLE IF EXISTS tbl_history_promosi_karyawan CASCADE;
        DROP TABLE IF EXISTS tbl_history_rotasi_karyawan CASCADE;
        DROP TABLE IF EXISTS tbl_employees CASCADE;
        DROP TABLE IF EXISTS tbl_jabatan CASCADE;
        DROP TABLE IF EXISTS tbl_units_kerja CASCADE;
        DROP TABLE IF EXISTS users CASCADE;
    ";
    $db->exec($dropTablesSql);
    echo "Tabel lama berhasil dihapus.\n";

    echo "Menjalankan migrasi database...\n";
    $migrationsDir = __DIR__ . '/migrations/';
    $migrationFiles = glob($migrationsDir . '*.sql');
    sort($migrationFiles); // Ensure ordered execution

    foreach ($migrationFiles as $file) {
        $filename = basename($file);
        echo "Menjalankan migrasi: {$filename}...\n";
        $sql = file_get_contents($file);
        $db->exec($sql);
    }
    echo "Semua file migrasi berhasil dijalankan.\n";

    echo "Menjalankan database seeders...\n";
    
    $userSeeder = new \Database\Seeders\UserSeeder();
    $userSeeder->run($db);

    $unitKerjaSeeder = new \Database\Seeders\UnitKerjaSeeder();
    $unitKerjaSeeder->run($db);

    $jabatanSeeder = new \Database\Seeders\JabatanSeeder();
    $jabatanSeeder->run($db);

    echo "Inisialisasi database selesai dengan sukses!\n";

} catch (\Exception $e) {
    echo "Terjadi kesalahan: " . $e->getMessage() . "\n";
    exit(1);
}
