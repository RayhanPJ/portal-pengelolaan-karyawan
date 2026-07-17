<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Core\Session;
use App\Models\Employee;
use App\Models\UnitKerja;
use App\Models\Rotasi;

class RotasiController extends Controller {

    public function __construct() {
        AuthMiddleware::check();
    }

    /**
     * Display all rotation history records
     */
    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $rotasiModel = new Rotasi();
        $rotations = $rotasiModel->getAll($search, $limit, $offset);
        $totalRotations = $rotasiModel->countAll($search);
        $totalPages = ceil($totalRotations / $limit);

        $this->render('rotasi/index', [
            'title' => 'Riwayat Rotasi Pegawai',
            'rotations' => $rotations,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalRotations' => $totalRotations
        ]);
    }

    /**
     * Show form to perform employee rotation
     */
    public function create() {
        $employeeModel = new Employee();
        $unitModel = new UnitKerja();

        // Check if an employee ID was passed to pre-select
        $preSelectedEmployeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
        $preSelectedEmployee = null;
        if ($preSelectedEmployeeId > 0) {
            $preSelectedEmployee = $employeeModel->getById($preSelectedEmployeeId);
        }

        // We only show active employees for rotation
        $employees = $employeeModel->getAll('', 'aktif', 1000, 0);

        $this->render('rotasi/create', [
            'title' => 'Input Rotasi Karyawan',
            'employees' => $employees,
            'units' => $unitModel->getAll(),
            'preSelectedEmployee' => $preSelectedEmployee
        ]);
    }

    /**
     * Store rotation in database
     */
    public function store() {
        $employeeId = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : 0;
        $unitTujuanId = isset($_POST['unit_kerja_tujuan_id']) ? (int)$_POST['unit_kerja_tujuan_id'] : 0;
        $tanggalRotasi = isset($_POST['tanggal_rotasi']) ? $_POST['tanggal_rotasi'] : '';
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

        Session::setOld($_POST);

        // Validation
        if ($employeeId <= 0 || $unitTujuanId <= 0 || empty($tanggalRotasi)) {
            Session::flash('error', 'Semua field wajib diisi.');
            $this->redirect('/rotasi/create' . ($employeeId > 0 ? "?employee_id={$employeeId}" : ''));
        }

        $employeeModel = new Employee();
        $employee = $employeeModel->getById($employeeId);

        if (!$employee) {
            Session::flash('error', 'Karyawan tidak ditemukan.');
            $this->redirect('/rotasi/create');
        }

        $unitAsalId = $employee['unit_kerja_id'];

        if ($unitAsalId === $unitTujuanId) {
            Session::flash('error', 'Unit kerja tujuan harus berbeda dengan unit kerja asal saat ini.');
            $this->redirect("/rotasi/create?employee_id={$employeeId}");
        }

        $rotasiModel = new Rotasi();
        $createdBy = Session::get('user_id');

        try {
            if ($rotasiModel->rotateEmployee($employeeId, $unitAsalId, $unitTujuanId, $tanggalRotasi, $keterangan, $createdBy)) {
                Session::flash('success', "Berhasil melakukan rotasi unit kerja untuk pegawai {$employee['nama']}.");
                Session::clearOld();
                $this->redirect("/employees/show/{$employeeId}");
            } else {
                Session::flash('error', 'Gagal memproses rotasi.');
                $this->redirect("/rotasi/create?employee_id={$employeeId}");
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            $this->redirect("/rotasi/create?employee_id={$employeeId}");
        }
    }
}
