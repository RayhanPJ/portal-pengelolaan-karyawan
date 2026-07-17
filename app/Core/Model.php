<?php

namespace App\Core;

use App\Config\Database;

class Model {
    /**
     * @var \PDO
     */
    protected $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    /**
     * Start a DB transaction
     */
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }

    /**
     * Commit the DB transaction
     */
    public function commit() {
        return $this->db->commit();
    }

    /**
     * Rollback the DB transaction
     */
    public function rollBack() {
        return $this->db->rollBack();
    }
}
