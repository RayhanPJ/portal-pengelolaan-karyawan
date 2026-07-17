<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middlewares\AuthMiddleware;
use App\Core\Session;
use App\Models\Employee;
use App\Models\UnitKerja;
use App\Models\Jabatan;
use App\Models\Rotasi;
use App\Models\Promosi;

class EmployeeController extends Controller {
    
    public function __construct() {
        // Protect all routes in this controller
        AuthMiddleware::check();
    }

    /**
     * Display a list of employees
     */
    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $status = isset($_GET['status']) && $_GET['status'] === 'nonaktif' ? 'nonaktif' : 'aktif';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $employeeModel = new Employee();
        $employees = $employeeModel->getAll($search, $status, $limit, $offset);
        $totalEmployees = $employeeModel->countAll($search, $status);
        $totalPages = ceil($totalEmployees / $limit);

        $this->render('employees/index', [
            'title' => 'Daftar Karyawan',
            'employees' => $employees,
            'search' => $search,
            'status' => $status,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalEmployees' => $totalEmployees
        ]);
    }

    /**
     * Display form to create new employee
     */
    public function create() {
        $unitModel = new UnitKerja();
        $jabatanModel = new Jabatan();

        $this->render('employees/create', [
            'title' => 'Tambah Karyawan Baru',
            'units' => $unitModel->getAll(),
            'jabatans' => $jabatanModel->getAll()
        ]);
    }

    /**
     * Store new employee in database
     */
    public function store() {
        $nip = isset($_POST['nip']) ? trim($_POST['nip']) : '';
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $no_telp = isset($_POST['no_telp']) ? trim($_POST['no_telp']) : '';
        $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
        $jenis_kelamin = isset($_POST['jenis_kelamin']) ? trim($_POST['jenis_kelamin']) : '';
        $tanggal_lahir = isset($_POST['tanggal_lahir']) && !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
        $tanggal_masuk = isset($_POST['tanggal_masuk']) ? $_POST['tanggal_masuk'] : '';
        $unit_kerja_id = isset($_POST['unit_kerja_id']) ? (int)$_POST['unit_kerja_id'] : 0;
        $jabatan_id = isset($_POST['jabatan_id']) ? (int)$_POST['jabatan_id'] : 0;

        Session::setOld($_POST);

        // Validation
        if (empty($nip) || empty($nama) || empty($jenis_kelamin) || empty($tanggal_masuk) || empty($unit_kerja_id) || empty($jabatan_id)) {
            Session::flash('error', 'Semua field bertanda bintang (*) wajib diisi.');
            $this->redirect('/employees/create');
        }

        if (!in_array($jenis_kelamin, ['L', 'P'])) {
            Session::flash('error', 'Jenis kelamin tidak valid.');
            $this->redirect('/employees/create');
        }

        $employeeModel = new Employee();

        // Check if NIP is unique
        if ($employeeModel->isNipExists($nip)) {
            Session::flash('error', 'NIP sudah terdaftar di sistem.');
            $this->redirect('/employees/create');
        }

        // Save
        $data = [
            'nip' => $nip,
            'nama' => $nama,
            'email' => $email ?: null,
            'no_telp' => $no_telp ?: null,
            'alamat' => $alamat ?: null,
            'jenis_kelamin' => $jenis_kelamin,
            'tanggal_lahir' => $tanggal_lahir,
            'tanggal_masuk' => $tanggal_masuk,
            'unit_kerja_id' => $unit_kerja_id,
            'jabatan_id' => $jabatan_id
        ];

        if ($employeeModel->create($data)) {
            Session::flash('success', 'Karyawan berhasil ditambahkan.');
            Session::clearOld();
            $this->redirect('/employees');
        } else {
            Session::flash('error', 'Gagal menambahkan karyawan. Silakan coba lagi.');
            $this->redirect('/employees/create');
        }
    }

    /**
     * Display details and history logs of an employee
     */
    public function show($id) {
        $employeeModel = new Employee();
        $employee = $employeeModel->getById($id);

        if (!$employee) {
            echo "<h1>Karyawan tidak ditemukan</h1>";
            exit;
        }

        $rotasiModel = new Rotasi();
        $promosiModel = new Promosi();

        $historyRotasi = $rotasiModel->getByEmployeeId($id);
        $historyPromosi = $promosiModel->getByEmployeeId($id);

        $this->render('employees/show', [
            'title' => 'Detail Karyawan: ' . $employee['nama'],
            'employee' => $employee,
            'historyRotasi' => $historyRotasi,
            'historyPromosi' => $historyPromosi
        ]);
    }

    /**
     * Display form to edit an employee
     */
    public function edit($id) {
        $employeeModel = new Employee();
        $employee = $employeeModel->getById($id);

        if (!$employee) {
            echo "<h1>Karyawan tidak ditemukan</h1>";
            exit;
        }

        $unitModel = new UnitKerja();
        $jabatanModel = new Jabatan();

        $this->render('employees/edit', [
            'title' => 'Edit Data Karyawan',
            'employee' => $employee,
            'units' => $unitModel->getAll(),
            'jabatans' => $jabatanModel->getAll()
        ]);
    }

    /**
     * Update employee personal details in database
     */
    public function update($id) {
        $nip = isset($_POST['nip']) ? trim($_POST['nip']) : '';
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $no_telp = isset($_POST['no_telp']) ? trim($_POST['no_telp']) : '';
        $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
        $jenis_kelamin = isset($_POST['jenis_kelamin']) ? trim($_POST['jenis_kelamin']) : '';
        $tanggal_lahir = isset($_POST['tanggal_lahir']) && !empty($_POST['tanggal_lahir']) ? $_POST['tanggal_lahir'] : null;
        $tanggal_masuk = isset($_POST['tanggal_masuk']) ? $_POST['tanggal_masuk'] : '';

        Session::setOld($_POST);

        // Validation
        if (empty($nip) || empty($nama) || empty($jenis_kelamin) || empty($tanggal_masuk)) {
            Session::flash('error', 'Semua field bertanda bintang (*) wajib diisi.');
            $this->redirect("/employees/edit/{$id}");
        }

        if (!in_array($jenis_kelamin, ['L', 'P'])) {
            Session::flash('error', 'Jenis kelamin tidak valid.');
            $this->redirect("/employees/edit/{$id}");
        }

        $employeeModel = new Employee();

        // Check if NIP is unique (excluding self)
        if ($employeeModel->isNipExists($nip, $id)) {
            Session::flash('error', 'NIP sudah terdaftar pada karyawan lain.');
            $this->redirect("/employees/edit/{$id}");
        }

        // Save (note: unit_kerja_id and jabatan_id are NOT present in parameter)
        $data = [
            'nip' => $nip,
            'nama' => $nama,
            'email' => $email ?: null,
            'no_telp' => $no_telp ?: null,
            'alamat' => $alamat ?: null,
            'jenis_kelamin' => $jenis_kelamin,
            'tanggal_lahir' => $tanggal_lahir,
            'tanggal_masuk' => $tanggal_masuk
        ];

        if ($employeeModel->update($id, $data)) {
            Session::flash('success', 'Data karyawan berhasil diperbarui.');
            Session::clearOld();
            $this->redirect('/employees');
        } else {
            Session::flash('error', 'Gagal memperbarui data karyawan.');
            $this->redirect("/employees/edit/{$id}");
        }
    }

    /**
     * Soft delete an employee
     */
    public function delete($id) {
        $employeeModel = new Employee();
        if ($employeeModel->softDelete($id)) {
            Session::flash('success', 'Karyawan berhasil dinonaktifkan (soft delete).');
        } else {
            Session::flash('error', 'Gagal menonaktifkan karyawan.');
        }
        $this->redirect('/employees');
    }

    /**
     * Restore a soft deleted employee
     */
    public function restore($id) {
        $employeeModel = new Employee();
        if ($employeeModel->restore($id)) {
            Session::flash('success', 'Karyawan berhasil diaktifkan kembali.');
        } else {
            Session::flash('error', 'Gagal mengaktifkan kembali karyawan.');
        }
        // Redirect to nonactive view to verify restore
        $this->redirect('/employees?status=nonaktif');
    }
}
