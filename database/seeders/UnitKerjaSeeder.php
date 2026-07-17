<?php

namespace Database\Seeders;

class UnitKerjaSeeder {
    public function run(\PDO $db) {
        $units = [
            [
                'kode_unit' => 'DIV-IT',
                'nama_unit' => 'Divisi Teknologi Informasi',
                'deskripsi' => 'Mengelola infrastruktur IT, sistem informasi, dan pengembangan perangkat lunak.'
            ],
            [
                'kode_unit' => 'DIV-HRD',
                'nama_unit' => 'Divisi Sumber Daya Manusia',
                'deskripsi' => 'Mengelola rekrutmen, pelatihan, payroll, dan kesejahteraan pegawai.'
            ],
            [
                'kode_unit' => 'DIV-FIN',
                'nama_unit' => 'Divisi Keuangan & Akuntansi',
                'deskripsi' => 'Mengelola laporan keuangan, anggaran perpajakan, dan kas perusahaan.'
            ],
            [
                'kode_unit' => 'DIV-MKT',
                'nama_unit' => 'Divisi Pemasaran & Penjualan',
                'deskripsi' => 'Melakukan promosi produk, branding, dan menjaga relasi dengan klien.'
            ],
            [
                'kode_unit' => 'DIV-OPS',
                'nama_unit' => 'Divisi Operasional',
                'deskripsi' => 'Menjalankan kegiatan operasional harian bisnis inti perusahaan.'
            ]
        ];

        $stmt = $db->prepare("INSERT INTO tbl_units_kerja (kode_unit, nama_unit, deskripsi) VALUES (:kode_unit, :nama_unit, :deskripsi)");
        foreach ($units as $unit) {
            $stmt->execute($unit);
        }
        echo "UnitKerjaSeeder: 5 unit kerja berhasil di-seed.\n";
    }
}
