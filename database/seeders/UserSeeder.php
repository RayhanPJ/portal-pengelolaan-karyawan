<?php

namespace Database\Seeders;

class UserSeeder {
    public function run(\PDO $db) {
        $users = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role' => 'admin',
                'nama' => 'Administrator Utama'
            ],
            [
                'username' => 'user',
                'password' => password_hash('user123', PASSWORD_BCRYPT),
                'role' => 'user',
                'nama' => 'User Biasa'
            ]
        ];

        $stmt = $db->prepare("INSERT INTO users (username, password, role, nama) VALUES (:username, :password, :role, :nama)");
        foreach ($users as $user) {
            $stmt->execute($user);
        }
        echo "UserSeeder: 2 user berhasil di-seed.\n";
    }
}
