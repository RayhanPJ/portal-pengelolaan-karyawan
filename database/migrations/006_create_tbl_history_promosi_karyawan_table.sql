CREATE TABLE IF NOT EXISTS tbl_history_promosi_karyawan (
    id SERIAL PRIMARY KEY,
    employee_id INTEGER NOT NULL REFERENCES tbl_employees(id) ON DELETE CASCADE,
    jabatan_asal_id INTEGER NOT NULL REFERENCES tbl_jabatan(id) ON DELETE RESTRICT,
    jabatan_tujuan_id INTEGER NOT NULL REFERENCES tbl_jabatan(id) ON DELETE RESTRICT,
    tanggal_promosi DATE NOT NULL,
    keterangan TEXT DEFAULT NULL,
    created_by INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
