# Lab Sheet Pertemuan 11: Basis Data Berorientasi Objek dengan PDO

## 1. Gambaran Proyek & Progres Awal
Proyek ini merupakan implementasi awal basis data berorientasi objek menggunakan **PHP 8** dan **PDO** (`prepared statements`) untuk entitas akademik (`siswa`). Struktur ini disiapkan sebagai fondasi awal proyek kelompok sebelum dikembangkan lebih lanjut sesuai kebutuhan fitur akhir.

## 2. Struktur Folder & Berkas
- `database.sql` — Skema database `pbo_pertemuan_11`, tabel `siswa`, dan data awal contoh.
- `config/Database.php` — Kelas `Config\Database` untuk mengelola koneksi `PDO` (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, dan `ATTR_EMULATE_PREPARES => false`).
- `src/SiswaRepository.php` — Kelas `App\SiswaRepository` dengan operasi CRUD lengkap (`create`, `findAll`, `findById`, `update`, dan `delete`) menggunakan parameterized query.
- `src/demo_sql_injection.php` — Perbandingan alur input berisiko SQL Injection (string concatenation) dengan alur aman berbasis `prepare()` dan `execute()` pada PDO.
- `public/index.php` — Halaman web sederhana berisi form tambah data, daftar data siswa, dan aksi hapus data.

## 3. Langkah Menjalankan di Lokal
1. Impor berkas `database.sql` ke MySQL/MariaDB (misalnya lewat phpMyAdmin, HeidiSQL, atau CLI):
   ```bash
   mysql -u root -p < database.sql
  
