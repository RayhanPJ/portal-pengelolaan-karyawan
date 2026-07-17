<?php

namespace App\Models;

use App\Core\Model;

class Employee extends Model {
    /**
     * Get all employees with filters and pagination
     */
    public function getAll($search = '', $status = 'aktif', $limit = 10, $offset = 0) {
        $sql = "SELECT e.*, u.nama_unit, j.nama_jabatan, j.level as level_jabatan 
                FROM tbl_employees e
                JOIN tbl_units_kerja u ON e.unit_kerja_id = u.id
                JOIN tbl_jabatan j ON e.jabatan_id = j.id
                WHERE e.status = :status";
        
        $params = ['status' => $status];

        if (!empty($search)) {
            $sql .= " AND (e.nama ILIKE :search OR e.nip ILIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY e.id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', $params['status'], \PDO::PARAM_STR);
        if (!empty($search)) {
            $stmt->bindValue(':search', $params['search'], \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count total employees matching filter
     */
    public function countAll($search = '', $status = 'aktif') {
        $sql = "SELECT COUNT(*) FROM tbl_employees WHERE status = :status";
        $params = ['status' => $status];

        if (!empty($search)) {
            $sql .= " AND (nama ILIKE :search OR nip ILIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get employee by ID
     */
    public function getById($id) {
        $sql = "SELECT e.*, u.nama_unit, j.nama_jabatan, j.level as level_jabatan 
                FROM tbl_employees e
                JOIN tbl_units_kerja u ON e.unit_kerja_id = u.id
                JOIN tbl_jabatan j ON e.jabatan_id = j.id
                WHERE e.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Check if NIP is already taken (excluding self if editing)
     */
    public function isNipExists($nip, $excludeId = null) {
        $sql = "SELECT COUNT(*) FROM tbl_employees WHERE nip = :nip";
        $params = ['nip' => $nip];
        if ($excludeId !== null) {
            $sql .= " AND id != :excludeId";
            $params['excludeId'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Create employee
     */
    public function create($data) {
        $sql = "INSERT INTO tbl_employees (nip, nama, email, no_telp, alamat, jenis_kelamin, tanggal_lahir, tanggal_masuk, unit_kerja_id, jabatan_id, status)
                VALUES (:nip, :nama, :email, :no_telp, :alamat, :jenis_kelamin, :tanggal_lahir, :tanggal_masuk, :unit_kerja_id, :jabatan_id, 'aktif')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Update employee personal details (does not change unit or jabatan)
     */
    public function update($id, $data) {
        $sql = "UPDATE tbl_employees 
                SET nip = :nip, 
                    nama = :nama, 
                    email = :email, 
                    no_telp = :no_telp, 
                    alamat = :alamat, 
                    jenis_kelamin = :jenis_kelamin, 
                    tanggal_lahir = :tanggal_lahir, 
                    tanggal_masuk = :tanggal_masuk,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Soft delete employee
     */
    public function softDelete($id) {
        $stmt = $this->db->prepare("UPDATE tbl_employees SET status = 'nonaktif', updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Restore soft deleted employee
     */
    public function restore($id) {
        $stmt = $this->db->prepare("UPDATE tbl_employees SET status = 'aktif', updated_at = CURRENT_TIMESTAMP WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
