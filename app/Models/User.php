<?php

namespace App\Models;

use App\Core\Model;

class User extends Model {
    /**
     * Find a user by their username
     */
    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }
}
