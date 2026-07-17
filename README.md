# Portal Pengelolaan Karyawan / Kepegawaian

Aplikasi web portal pengelolaan kepegawaian (CRUD Karyawan, Rotasi Unit Kerja, dan Promosi Jabatan) yang dibangun menggunakan **PHP Native 5.6 (OOP)**, **PostgreSQL**, **Bootstrap 4.1.3 (Lokal)**, dan **Docker & Docker Compose**.

---

## 1. Akun Autentikasi Default (Seeder)

Gunakan kredensial berikut setelah inisialisasi database:

| Username | Password | Role | Akses Sistem |
|---|---|---|---|
| `admin` | `admin123` | `admin` | **Dizinkan** (Akses Penuh) |
| `user` | `user123` | `user` | **Ditolak** ("Akun tidak memiliki akses...") |

---

## 2. Cara Menjalankan

Pilih salah satu dari dua metode di bawah ini untuk menjalankan aplikasi:

### OPSI A: Setup di Localhost (Tanpa Docker)

Pastikan Anda memiliki **PHP >= 5.6** dengan ekstensi `pdo_pgsql` aktif, dan database **PostgreSQL** yang berjalan secara lokal.

1. **Buat Database**
   Buka database client Anda dan buat database kosong baru:
   ```sql
   CREATE DATABASE db_portal_kepegawaian;
   ```

2. **Salin & Sesuaikan Konfigurasi Environment**
   Salin berkas `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka berkas `.env` dan sesuaikan kredensial PostgreSQL lokal Anda:
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_NAME=db_portal_kepegawaian
   DB_USER=username_postgres_anda
   DB_PASSWORD=password_postgres_anda
   APP_URL=http://localhost:8000
   APP_ENV=local
   ```

3. **Inisialisasi Database (Migrasi & Seed)**
   Jalankan script inisialisasi database melalui terminal:
   ```bash
   php database/db_init.php
   ```
   *Script ini akan membuat tabel-tabel yang diperlukan dan memasukkan data master awal (Unit, Jabatan, dan User).*

4. **Jalankan Built-in Web Server PHP**
   Jalankan perintah berikut di root folder proyek:
   ```bash
   php -S localhost:8000 -t public/
   ```

5. **Akses Aplikasi**
   Buka browser Anda dan akses: [http://localhost:8000](http://localhost:8000)

---

### OPSI B: Setup Menggunakan Docker & Docker Compose

Pastikan Anda telah memasang **Docker Desktop** dan **Docker Compose**.

1. **Jalankan Container**
   Jalankan perintah berikut untuk mengunduh image, melakukan build, dan menjalankan container secara background:
   ```bash
   docker-compose up --build -d
   ```

2. **Inisialisasi Database di Dalam Container**
   Jalankan script inisialisasi database di dalam container aplikasi:
   ```bash
   docker-compose exec app php database/db_init.php
   ```

3. **Akses Aplikasi**
   Buka browser Anda dan akses: [http://localhost:8000](http://localhost:8000)

4. **Menghentikan Container**
   Untuk mematikan container, jalankan:
   ```bash
   docker-compose down
   ```

5. **Pengecekan Environment & Database di Docker**
   * **Mengecek Status Container**:
     ```bash
     docker-compose ps
     ```
   * **Mengecek Log Database (Memastikan PostgreSQL Aktif & Siap)**:
     ```bash
     docker logs portal_db
     ```
   * **Mengecek Environment Variables Terbaca di Container**:
     ```bash
     docker exec -it portal_app printenv | grep DB_
     ```
   * **Mengecek Isi Berkas `.env` di Dalam Container**:
     ```bash
     docker exec -it portal_app cat /var/www/html/.env
     ```
   * **Melihat Daftar & Isi Tabel Database (psql CLI)**:
     ```bash
     docker exec -it portal_db psql -U postgres -d db_portal_kepegawaian
     ```
     Di dalam prompt psql (`db_portal_kepegawaian=#`):
     * Ketik `\dt` lalu Enter untuk melihat daftar tabel.
     * Ketik `SELECT * FROM tbl_karyawan LIMIT 5;` lalu Enter untuk melihat isi data.
     * Ketik `\q` lalu Enter untuk keluar dari psql CLI.

---

## 3. Fitur Utama

- **Login & Logout**: Session-based auth yang aman dengan hashing password bcrypt (`password_hash`). Hanya peran `admin` yang lolos middleware filter.
- **Dashboard Statis**: Menampilkan total pegawai aktif, dinonaktifkan, total unit, total jabatan, serta log rotasi & promosi terbaru.
- **CRUD Karyawan**: 
  - List data dengan fitur pencarian nama/NIP, filter status aktif/nonaktif, dan paginasi halaman.
  - Soft-delete (set status `nonaktif`) & Restore (aktifkan kembali).
  - Pada halaman Edit Karyawan, kolom Unit Kerja dan Jabatan dikunci (read-only) untuk menjamin konsistensi data riwayat.
- **Rotasi Unit Kerja (Menu Khusus)**: 
  - Formulir khusus memindahkan unit kerja pegawai.
  - Mengharuskan unit tujuan berbeda dari unit asal.
  - Menulis baris log riwayat ke `tbl_history_rotasi_karyawan` dan memperbarui data pegawai `unit_kerja_id` dalam satu transaksi database.
- **Promosi Jabatan (Menu Khusus)**:
  - Formulir memindahkan jabatan pegawai.
  - Menampilkan peringatan (warning) non-blocking via JavaScript jika jabatan tujuan setara atau lebih rendah dari jabatan saat ini.
  - Menulis log ke `tbl_history_promosi_karyawan` dan memperbarui `jabatan_id` pegawai dalam satu transaksi database.
- **Detail Karyawan**: Menampilkan profil lengkap beserta tabel riwayat rotasi unit kerja dan promosi jabatan khusus pegawai tersebut.

---

## 4. Struktur Direktori

```
├── app/
│   ├── Config/          # Berkas konfigurasi Database dan URL
│   ├── Core/            # Kerangka dasar MVC (Router, Controller, Model, Session)
│   ├── Helpers/         # Helper utility (LoadEnv, formatDate, XSS escape)
│   ├── Middlewares/     # Middleware otorisasi admin
│   ├── Controllers/     # Logika aplikasi (Auth, Employee, Rotasi, Promosi, Dashboard)
│   └── Models/          # Logika database (Query & Transaksi)
├── database/
│   ├── migrations/      # Berkas DDL SQL pembuatan tabel
│   ├── seeders/         # Berkas data awal (User, Unit Kerja, Jabatan)
│   └── db_init.php      # Script runner inisialisasi DB
├── docker/              # Konfigurasi lingkungan Docker
│   ├── php/
│   │   └── Dockerfile   # Konfigurasi image docker PHP 5.6 Apache
│   └── custom-php.ini   # Konfigurasi PHP custom
├── public/              # Document Root server
│   ├── assets/          # Berkas CSS dan JS statis
│   ├── index.php        # Front Controller
│   └── .htaccess        # Pengalihan URL ke index.php
├── resources/
│   └── views/           # Berkas template tampilan HTML (Blade-like)
├── docker-compose.yml   # Konfigurasi orkestrasi kontainer PHP & Postgres
└── .env                 # Berkas konfigurasi environment
```
