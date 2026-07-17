<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Models\Employee;
use App\Models\UnitKerja;
use App\Models\Jabatan;
use App\Models\Rotasi;
use App\Models\Promosi;

class DashboardController extends Controller {
    /**
     * Display Dashboard
     */
    public function index() {
        // Enforce admin login
        AuthMiddleware::check();

        $employeeModel = new Employee();
        $unitModel = new UnitKerja();
        $jabatanModel = new Jabatan();
        $rotasiModel = new Rotasi();
        $promosiModel = new Promosi();

        // Compile counts
        $stats = [
            'total_aktif' => $employeeModel->countAll('', 'aktif'),
            'total_nonaktif' => $employeeModel->countAll('', 'nonaktif'),
            'total_unit' => count($unitModel->getAll()),
            'total_jabatan' => count($jabatanModel->getAll()),
        ];

        // Retrieve latest 5 logs
        $recentRotations = $rotasiModel->getAll('', 5, 0);
        $recentPromotions = $promosiModel->getAll('', 5, 0);

        $this->render('dashboard', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recentRotations' => $recentRotations,
            'recentPromotions' => $recentPromotions
        ]);
    }
}
