CREATE TABLE IF NOT EXISTS tbl_employees (
    id SERIAL PRIMARY KEY,
    nip VARCHAR(30) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_telp VARCHAR(20) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    jenis_kelamin VARCHAR(1) NOT NULL CHECK (jenis_kelamin IN ('L', 'P')),
    tanggal_lahir DATE DEFAULT NULL,
    tanggal_masuk DATE NOT NULL,
    unit_kerja_id INTEGER NOT NULL REFERENCES tbl_units_kerja(id) ON DELETE RESTRICT,
    jabatan_id INTEGER NOT NULL REFERENCES tbl_jabatan(id) ON DELETE RESTRICT,
    status VARCHAR(20) NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT NULL
);
