<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Core\Session;
use App\Models\Employee;
use App\Models\Jabatan;
use App\Models\Promosi;

class PromosiController extends Controller {

    public function __construct() {
        AuthMiddleware::check();
    }

    /**
     * Display all promotion history records
     */
    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $promosiModel = new Promosi();
        $promotions = $promosiModel->getAll($search, $limit, $offset);
        $totalPromotions = $promosiModel->countAll($search);
        $totalPages = ceil($totalPromotions / $limit);

        $this->render('promosi/index', [
            'title' => 'Riwayat Promosi Pegawai',
            'promotions' => $promotions,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalPromotions' => $totalPromotions
        ]);
    }

    /**
     * Show form to perform employee promotion
     */
    public function create() {
        $employeeModel = new Employee();
        $jabatanModel = new Jabatan();

        // Check if an employee ID was passed to pre-select
        $preSelectedEmployeeId = isset($_GET['employee_id']) ? (int)$_GET['employee_id'] : 0;
        $preSelectedEmployee = null;
        if ($preSelectedEmployeeId > 0) {
            $preSelectedEmployee = $employeeModel->getById($preSelectedEmployeeId);
        }

        // We only show active employees for promotion
        $employees = $employeeModel->getAll('', 'aktif', 1000, 0);

        $this->render('promosi/create', [
            'title' => 'Input Promosi/Mutasi Jabatan Karyawan',
            'employees' => $employees,
            'jabatans' => $jabatanModel->getAll(),
            'preSelectedEmployee' => $preSelectedEmployee
        ]);
    }

    /**
     * Store promotion in database
     */
    public function store() {
        $employeeId = isset($_POST['employee_id']) ? (int)$_POST['employee_id'] : 0;
        $jabatanTujuanId = isset($_POST['jabatan_tujuan_id']) ? (int)$_POST['jabatan_tujuan_id'] : 0;
        $tanggalPromosi = isset($_POST['tanggal_promosi']) ? $_POST['tanggal_promosi'] : '';
        $keterangan = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

        Session::setOld($_POST);

        // Validation
        if ($employeeId <= 0 || $jabatanTujuanId <= 0 || empty($tanggalPromosi)) {
            Session::flash('error', 'Semua field wajib diisi.');
            $this->redirect('/promosi/create' . ($employeeId > 0 ? "?employee_id={$employeeId}" : ''));
        }

        $employeeModel = new Employee();
        $employee = $employeeModel->getById($employeeId);

        if (!$employee) {
            Session::flash('error', 'Karyawan tidak ditemukan.');
            $this->redirect('/promosi/create');
        }

        $jabatanAsalId = $employee['jabatan_id'];

        if ($jabatanAsalId === $jabatanTujuanId) {
            Session::flash('error', 'Jabatan tujuan harus berbeda dengan jabatan asal saat ini.');
            $this->redirect("/promosi/create?employee_id={$employeeId}");
        }

        $promosiModel = new Promosi();
        $createdBy = Session::get('user_id');

        try {
            if ($promosiModel->promoteEmployee($employeeId, $jabatanAsalId, $jabatanTujuanId, $tanggalPromosi, $keterangan, $createdBy)) {
                Session::flash('success', "Berhasil melakukan promosi/mutasi jabatan untuk pegawai {$employee['nama']}.");
                Session::clearOld();
                $this->redirect("/employees/show/{$employeeId}");
            } else {
                Session::flash('error', 'Gagal memproses promosi.');
                $this->redirect("/promosi/create?employee_id={$employeeId}");
            }
        } catch (\Exception $e) {
            Session::flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
            $this->redirect("/promosi/create?employee_id={$employeeId}");
        }
    }
}
