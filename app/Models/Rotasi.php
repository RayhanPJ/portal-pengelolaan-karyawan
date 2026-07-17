<?php

namespace App\Models;

use App\Core\Model;

class Rotasi extends Model {
    /**
     * Get all rotation history with pagination and search
     */
    public function getAll($search = '', $limit = 10, $offset = 0) {
        $whereClause = "";
        if (!empty($search)) {
            $whereClause = "WHERE e.nama ILIKE :search OR e.nip ILIKE :search";
        }

        $sql = "SELECT r.*, e.nama as employee_name, e.nip as employee_nip, 
                       ua.nama_unit as unit_asal_name, ut.nama_unit as unit_tujuan_name,
                       u.nama as admin_name
                FROM tbl_history_rotasi_karyawan r
                JOIN tbl_employees e ON r.employee_id = e.id
                JOIN tbl_units_kerja ua ON r.unit_kerja_asal_id = ua.id
                JOIN tbl_units_kerja ut ON r.unit_kerja_tujuan_id = ut.id
                JOIN users u ON r.created_by = u.id
                $whereClause
                ORDER BY r.id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        if (!empty($search)) {
            $stmt->bindValue(':search', '%' . $search . '%', \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Count all rotation history records
     */
    public function countAll($search = '') {
        $whereClause = "";
        if (!empty($search)) {
            $whereClause = "WHERE e.nama ILIKE :search OR e.nip ILIKE :search";
        }

        $sql = "SELECT COUNT(*) 
                FROM tbl_history_rotasi_karyawan r
                JOIN tbl_employees e ON r.employee_id = e.id
                $whereClause";
        
        if (!empty($search)) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['search' => '%' . $search . '%']);
            return (int)$stmt->fetchColumn();
        }

        return (int)$this->db->query($sql)->fetchColumn();
    }

    /**
     * Get rotation history by employee ID
     */
    public function getByEmployeeId($employeeId) {
        $sql = "SELECT r.*, ua.nama_unit as unit_asal_name, ut.nama_unit as unit_tujuan_name,
                       u.nama as admin_name
                FROM tbl_history_rotasi_karyawan r
                JOIN tbl_units_kerja ua ON r.unit_kerja_asal_id = ua.id
                JOIN tbl_units_kerja ut ON r.unit_kerja_tujuan_id = ut.id
                JOIN users u ON r.created_by = u.id
                WHERE r.employee_id = :employee_id
                ORDER BY r.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetchAll();
    }

    /**
     * Perform rotation transaction:
     * 1. Create history log
     * 2. Update employee's current unit kerja
     */
    public function rotateEmployee($employeeId, $unitAsalId, $unitTujuanId, $tanggalRotasi, $keterangan, $createdBy) {
        try {
            $this->beginTransaction();

            // 1. Insert history record
            $sqlInsert = "INSERT INTO tbl_history_rotasi_karyawan (employee_id, unit_kerja_asal_id, unit_kerja_tujuan_id, tanggal_rotasi, keterangan, created_by)
                          VALUES (:employee_id, :unit_kerja_asal_id, :unit_kerja_tujuan_id, :tanggal_rotasi, :keterangan, :created_by)";
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([
                'employee_id' => $employeeId,
                'unit_kerja_asal_id' => $unitAsalId,
                'unit_kerja_tujuan_id' => $unitTujuanId,
                'tanggal_rotasi' => $tanggalRotasi,
                'keterangan' => $keterangan ?: null,
                'created_by' => $createdBy
            ]);

            // 2. Update employee's current unit_kerja_id
            $sqlUpdate = "UPDATE tbl_employees 
                          SET unit_kerja_id = :unit_kerja_id, updated_at = CURRENT_TIMESTAMP 
                          WHERE id = :id";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->execute([
                'unit_kerja_id' => $unitTujuanId,
                'id' => $employeeId
            ]);

            $this->commit();
            return true;
        } catch (\Exception $e) {
            $this->rollBack();
            throw $e;
        }
    }
}
