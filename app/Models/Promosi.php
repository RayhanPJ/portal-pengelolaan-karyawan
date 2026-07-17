<?php

namespace App\Models;

use App\Core\Model;

class Promosi extends Model {
    /**
     * Get all promotion history with pagination and search
     */
    public function getAll($search = '', $limit = 10, $offset = 0) {
        $whereClause = "";
        if (!empty($search)) {
            $whereClause = "WHERE e.nama ILIKE :search OR e.nip ILIKE :search";
        }

        $sql = "SELECT p.*, e.nama as employee_name, e.nip as employee_nip, 
                       ja.nama_jabatan as jabatan_asal_name, jt.nama_jabatan as jabatan_tujuan_name,
                       u.nama as admin_name
                FROM tbl_history_promosi_karyawan p
                JOIN tbl_employees e ON p.employee_id = e.id
                JOIN tbl_jabatan ja ON p.jabatan_asal_id = ja.id
                JOIN tbl_jabatan jt ON p.jabatan_tujuan_id = jt.id
                JOIN users u ON p.created_by = u.id
                $whereClause
                ORDER BY p.id DESC LIMIT :limit OFFSET :offset";
        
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
     * Count all promotion history records
     */
    public function countAll($search = '') {
        $whereClause = "";
        if (!empty($search)) {
            $whereClause = "WHERE e.nama ILIKE :search OR e.nip ILIKE :search";
        }

        $sql = "SELECT COUNT(*) 
                FROM tbl_history_promosi_karyawan p
                JOIN tbl_employees e ON p.employee_id = e.id
                $whereClause";
        
        if (!empty($search)) {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['search' => '%' . $search . '%']);
            return (int)$stmt->fetchColumn();
        }

        return (int)$this->db->query($sql)->fetchColumn();
    }

    /**
     * Get promotion history by employee ID
     */
    public function getByEmployeeId($employeeId) {
        $sql = "SELECT p.*, ja.nama_jabatan as jabatan_asal_name, jt.nama_jabatan as jabatan_tujuan_name,
                       u.nama as admin_name
                FROM tbl_history_promosi_karyawan p
                JOIN tbl_jabatan ja ON p.jabatan_asal_id = ja.id
                JOIN tbl_jabatan jt ON p.jabatan_tujuan_id = jt.id
                JOIN users u ON p.created_by = u.id
                WHERE p.employee_id = :employee_id
                ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['employee_id' => $employeeId]);
        return $stmt->fetchAll();
    }

    /**
     * Perform promotion transaction:
     * 1. Create history log
     * 2. Update employee's current jabatan
     */
    public function promoteEmployee($employeeId, $jabatanAsalId, $jabatanTujuanId, $tanggalPromosi, $keterangan, $createdBy) {
        try {
            $this->beginTransaction();

            // 1. Insert history record
            $sqlInsert = "INSERT INTO tbl_history_promosi_karyawan (employee_id, jabatan_asal_id, jabatan_tujuan_id, tanggal_promosi, keterangan, created_by)
                          VALUES (:employee_id, :jabatan_asal_id, :jabatan_tujuan_id, :tanggal_promosi, :keterangan, :created_by)";
            $stmtInsert = $this->db->prepare($sqlInsert);
            $stmtInsert->execute([
                'employee_id' => $employeeId,
                'jabatan_asal_id' => $jabatanAsalId,
                'jabatan_tujuan_id' => $jabatanTujuanId,
                'tanggal_promosi' => $tanggalPromosi,
                'keterangan' => $keterangan ?: null,
                'created_by' => $createdBy
            ]);

            // 2. Update employee's current jabatan_id
            $sqlUpdate = "UPDATE tbl_employees 
                          SET jabatan_id = :jabatan_id, updated_at = CURRENT_TIMESTAMP 
                          WHERE id = :id";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            $stmtUpdate->execute([
                'jabatan_id' => $jabatanTujuanId,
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
