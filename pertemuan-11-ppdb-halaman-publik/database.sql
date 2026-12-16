-- =========================================================
-- Database PPDB SMK Nusantara (Pertemuan 10)
-- Jalankan di phpMyAdmin (tab SQL) atau terminal:
--   mysql -u root < database.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS ppdb_sekolah
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ppdb_sekolah;

CREATE TABLE IF NOT EXISTS calon_siswa (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    alamat        VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(20)  NOT NULL,
    agama         VARCHAR(20)  NOT NULL,
    sekolah_asal  VARCHAR(100) NOT NULL,
    jurusan       VARCHAR(50)  NOT NULL,
    waktu_daftar  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Kalau tabel sudah pernah dibuat sebelumnya tanpa kolom jurusan
ALTER TABLE calon_siswa ADD COLUMN IF NOT EXISTS jurusan VARCHAR(50) NOT NULL DEFAULT '' AFTER sekolah_asal;
