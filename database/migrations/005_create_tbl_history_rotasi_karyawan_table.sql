CREATE TABLE IF NOT EXISTS tbl_history_rotasi_karyawan (
    id SERIAL PRIMARY KEY,
    employee_id INTEGER NOT NULL REFERENCES tbl_employees(id) ON DELETE CASCADE,
    unit_kerja_asal_id INTEGER NOT NULL REFERENCES tbl_units_kerja(id) ON DELETE RESTRICT,
    unit_kerja_tujuan_id INTEGER NOT NULL REFERENCES tbl_units_kerja(id) ON DELETE RESTRICT,
    tanggal_rotasi DATE NOT NULL,
    keterangan TEXT DEFAULT NULL,
    created_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
