# PPDB SMK Nusantara — Pertemuan 9 (Backend dengan PHP)

Website pendaftaran calon siswa baru. Data dari form HTML dikirim ke PHP
(method POST), divalidasi di server, lalu disimpan ke file `data/pendaftar.json`.

## Fitur
- Beranda dengan statistik jumlah pendaftar (total & per jurusan)
- Halaman panduan pendaftaran (syarat, langkah, jadwal, jurusan)
- Formulir pendaftaran dengan pilihan jurusan
- Validasi di sisi server; jika ada kesalahan, isian sebelumnya tidak hilang
- Daftar semua pendaftar dalam tabel

## Struktur File
| File | Fungsi |
|---|---|
| `index.php` | Beranda + statistik pendaftar |
| `panduan.php` | Panduan pendaftaran |
| `form-daftar.php` | Halaman formulir pendaftaran |
| `form-isian.php` | Kolom-kolom form (dipakai ulang) |
| `proses-pendaftaran.php` | Menerima data POST, validasi, simpan, tampilkan hasil |
| `list-siswa.php` | Tabel semua pendaftar |
| `fungsi.php` | Daftar jurusan/agama, validasi, baca & simpan data |
| `layout.php` | Header, menu, dan footer yang sama di semua halaman |
| `style.css` | Tampilan (gradasi indigo–cyan) |
| `data/pendaftar.json` | Tempat penyimpanan data |

## Alur
```
form-daftar.php --POST--> proses-pendaftaran.php
    -> ambil_input_siswa()  (ambil $_POST)
    -> validasi_siswa()     (cek isian)
    -> simpan_pendaftar()   (tulis ke data/pendaftar.json)
    -> tampilkan hasil
list-siswa.php  -> ambil_semua_pendaftar() -> tabel HTML
```

## Cara Menjalankan
- **XAMPP:** salin folder ke `C:\xampp\htdocs\`, start Apache, buka `http://localhost/pertemuan-09-ppdb-backend`
- **Terminal:** di dalam folder jalankan `php -S localhost:8000`, buka `http://localhost:8000`
