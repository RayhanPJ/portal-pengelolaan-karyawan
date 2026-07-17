<?php

namespace App\Models;

use App\Core\Model;

class UnitKerja extends Model {
    /**
     * Get all work units ordered by name
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM tbl_units_kerja ORDER BY nama_unit ASC");
        return $stmt->fetchAll();
    }

    /**
     * Get a work unit by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_units_kerja WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
