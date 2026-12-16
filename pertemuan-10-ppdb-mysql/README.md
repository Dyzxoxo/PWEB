# PPDB SMK Nusantara — Pertemuan 10 (Database untuk Backend)

Lanjutan Pertemuan 9. Sebelumnya data disimpan di file JSON,
sekarang data disimpan di **database MySQL** (tabel `calon_siswa`).

## Kenapa memilih MySQL?
| Pertimbangan | File JSON (P9) | MySQL (P10) |
|---|---|---|
| Struktur data | Bebas, tidak dicek | Tabel dengan kolom & tipe data jelas |
| Mencari / menghitung | Harus baca semua data ke PHP | Cukup query SQL (`WHERE`, `COUNT`, `GROUP BY`) |
| Banyak user bersamaan | Rawan bentrok saat menulis file | Aman, ditangani database |
| Ketersediaan | - | Gratis, sudah ada di XAMPP + phpMyAdmin |

Data pendaftaran siswa bentuknya tetap (selalu nama, alamat, dst.), jadi
cocok memakai database relasional seperti MySQL.

## Yang berubah dari P9
- **Baru:** `koneksi.php` (koneksi ke MySQL) dan `database.sql` (membuat database & tabel)
- **Diubah:** bagian penyimpanan di `fungsi.php`
  - `simpan_pendaftar()` → `INSERT INTO calon_siswa ...` (prepared statement)
  - `ambil_semua_pendaftar()` → `SELECT * FROM calon_siswa`
  - `hitung_per_jurusan()` → `SELECT jurusan, COUNT(*) ... GROUP BY jurusan`
- **Dihapus:** folder `data/` (file JSON)
- Halaman lain (index, form, list, panduan) **tidak berubah**.

## Struktur Tabel `calon_siswa`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | nomor unik otomatis |
| nama | VARCHAR(100) | nama lengkap |
| alamat | VARCHAR(255) | alamat |
| jenis_kelamin | VARCHAR(20) | Laki-laki / Perempuan |
| agama | VARCHAR(20) | agama |
| sekolah_asal | VARCHAR(100) | sekolah asal |
| jurusan | VARCHAR(50) | pilihan jurusan |
| waktu_daftar | DATETIME | terisi otomatis |

## Cara Menjalankan (XAMPP)
1. Start **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin` → tab **SQL** → tempel isi `database.sql` → **Go**.
3. Salin folder ini ke `C:\xampp\htdocs\`, buka `http://localhost/pertemuan-10-ppdb-mysql`.

Kalau user/password MySQL bukan `root`/kosong, ubah di `koneksi.php`.
