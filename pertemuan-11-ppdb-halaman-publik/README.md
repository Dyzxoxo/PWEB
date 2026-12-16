# PPDB SMK Nusantara — Pertemuan 11 (CRUD Pendaftaran Siswa Baru)

Lanjutan Pertemuan 10. Sekarang data pendaftar bisa dikelola lengkap
dengan **CRUD**: Create, Read, Update, Delete.

## Fitur CRUD
| Operasi | Halaman | SQL |
|---|---|---|
| **Create** | `form-daftar.php` → `proses-pendaftaran.php` | `INSERT INTO calon_siswa ...` |
| **Read** (daftar) | `list-siswa.php` + pencarian & filter jurusan | `SELECT ... WHERE nama LIKE ? ...` |
| **Read** (detail) | `detail.php?id=...` | `SELECT * ... WHERE id = ?` |
| **Update** | `form-edit.php?id=...` → `proses-edit.php` | `UPDATE calon_siswa SET ... WHERE id = ?` |
| **Delete** | `hapus.php?id=...` (konfirmasi) → POST | `DELETE FROM calon_siswa WHERE id = ?` |

## Yang berubah dari P10
- **Baru:** `detail.php`, `form-edit.php`, `proses-edit.php`, `hapus.php`
- **Diubah:**
  - `fungsi.php`: tambah `ambil_pendaftar()`, `ubah_pendaftar()`, `hapus_pendaftar()`;
    `ambil_semua_pendaftar()` sekarang bisa mencari & memfilter
  - `list-siswa.php`: kotak pencarian, filter jurusan, tombol Detail/Edit/Hapus, pesan berhasil
  - `proses-pendaftaran.php`: tombol "Lihat Detail" setelah berhasil daftar
  - `style.css`: gaya untuk pencarian & tombol aksi
- `form-isian.php` dipakai ulang untuk form daftar **dan** form edit.

## Catatan Keamanan Sederhana
- Semua query memakai **prepared statement** (`?`) → aman dari SQL Injection.
- Hapus data memakai **halaman konfirmasi + method POST**, jadi data tidak terhapus
  hanya karena link dibuka.
- Setelah edit/hapus memakai pola **Post/Redirect/Get**, sehingga refresh halaman
  tidak mengirim ulang data.

## Cara Menjalankan (XAMPP)
1. Start **Apache** dan **MySQL**.
2. Jalankan `database.sql` di phpMyAdmin (tab SQL) jika belum.
3. Salin folder ke `C:\xampp\htdocs\`, buka `http://localhost/pertemuan-11-ppdb-halaman-publik`.
