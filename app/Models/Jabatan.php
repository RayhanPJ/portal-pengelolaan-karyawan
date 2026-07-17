<?php

namespace App\Models;

use App\Core\Model;

class Jabatan extends Model {
    /**
     * Get all job positions ordered by level (hierarchy)
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM tbl_jabatan ORDER BY level ASC");
        return $stmt->fetchAll();
    }

    /**
     * Get a job position by ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tbl_jabatan WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
