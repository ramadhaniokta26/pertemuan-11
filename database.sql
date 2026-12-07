CREATE DATABASE IF NOT EXISTS pbo_pertemuan_11
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan_11;

CREATE TABLE IF NOT EXISTS siswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(30) NOT NULL,
    nilai INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO siswa (nis, nama, kelas, nilai) VALUES
    ('24001', 'Andi Pratama', 'X RPL 1', 88),
    ('24002', 'Siti Rahma', 'X RPL 1', 92);
