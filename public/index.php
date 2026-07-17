<?php

/**
 * Portal Pengelolaan Karyawan - Entry Point
 * PHP Native 5.6 MVC Architecture
 */

// 1. Load helper functions
require_once __DIR__ . '/../app/Helpers/functions.php';

// 2. Load Autoloader (Composer with a custom PSR-4 fallback)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // PSR-4 Autoload Fallback for standalone/local setup before composer install
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $base_dir = __DIR__ . '/../app/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relative_class = substr($class, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) {
                require_once $file;
            }
        }
    });
}

// 3. Load Environment configuration
loadEnv(__DIR__ . '/../.env');

// Set timezone (default to Jakarta, WIB)
date_default_timezone_set('Asia/Jakarta');

// 4. Initialize Router
use App\Core\Router;

$router = new Router();

// --- Auth Routes ---
$router->get('login', 'AuthController@showLogin');
$router->post('login', 'AuthController@login');
$router->get('logout', 'AuthController@logout');

// --- Dashboard Route ---
$router->get('', 'DashboardController@index');

// --- Employee CRUD Routes ---
$router->get('employees', 'EmployeeController@index');
$router->get('employees/create', 'EmployeeController@create');
$router->post('employees/create', 'EmployeeController@store');
$router->get('employees/edit/{id}', 'EmployeeController@edit');
$router->post('employees/edit/{id}', 'EmployeeController@update');
$router->get('employees/show/{id}', 'EmployeeController@show');
$router->get('employees/delete/{id}', 'EmployeeController@delete');
$router->get('employees/restore/{id}', 'EmployeeController@restore');

// --- Rotasi Routes ---
$router->get('rotasi', 'RotasiController@index');
$router->get('rotasi/create', 'RotasiController@create');
$router->post('rotasi/create', 'RotasiController@store');

// --- Promosi Routes ---
$router->get('promosi', 'PromosiController@index');
$router->get('promosi/create', 'PromosiController@create');
$router->post('promosi/create', 'PromosiController@store');

// 5. Dispatch Route
$router->dispatch();
