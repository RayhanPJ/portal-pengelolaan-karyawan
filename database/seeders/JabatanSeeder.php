<?php

namespace Database\Seeders;

class JabatanSeeder {
    public function run(\PDO $db) {
        $jabatans = [
            [
                'kode_jabatan' => 'STF',
                'nama_jabatan' => 'Staff',
                'level' => 1,
                'deskripsi' => 'Karyawan pelaksana tugas operasional harian.'
            ],
            [
                'kode_jabatan' => 'SPV',
                'nama_jabatan' => 'Supervisor',
                'level' => 2,
                'deskripsi' => 'Pengawas jalannya operasional staff di unit kerja.'
            ],
            [
                'kode_jabatan' => 'AS-MGR',
                'nama_jabatan' => 'Assistant Manager',
                'level' => 3,
                'deskripsi' => 'Membantu Manager dalam perencanaan dan pengawasan operasional.'
            ],
            [
                'kode_jabatan' => 'MGR',
                'nama_jabatan' => 'Manager',
                'level' => 4,
                'deskripsi' => 'Kepala unit kerja yang merencanakan dan mengendalikan target kerja.'
            ],
            [
                'kode_jabatan' => 'GM',
                'nama_jabatan' => 'General Manager',
                'level' => 5,
                'deskripsi' => 'Mengawasi beberapa manager divisi dan melaporkan ke Direksi.'
            ],
            [
                'kode_jabatan' => 'DIR',
                'nama_jabatan' => 'Direktur',
                'level' => 6,
                'deskripsi' => 'Pimpinan tertinggi yang menentukan kebijakan strategis perusahaan.'
            ]
        ];

        $stmt = $db->prepare("INSERT INTO tbl_jabatan (kode_jabatan, nama_jabatan, level, deskripsi) VALUES (:kode_jabatan, :nama_jabatan, :level, :deskripsi)");
        foreach ($jabatans as $jabatan) {
            $stmt->execute($jabatan);
        }
        echo "JabatanSeeder: 6 jabatan berhasil di-seed.\n";
    }
}
