# PPDB SMK Nusantara — Pertemuan 13 (PHP Manajemen User)

Lanjutan Pertemuan 12. Website sekarang punya **login petugas** dan
**manajemen user** dengan dua role: **Admin** dan **Panitia**.

## Hak Akses
| Halaman / Fitur | Pengunjung (calon siswa) | Panitia | Admin |
|---|:-:|:-:|:-:|
| Beranda, Panduan, Formulir Daftar | ✓ | ✓ | ✓ |
| Bukti pendaftaran | hanya miliknya sendiri | ✓ | ✓ |
| Daftar & detail pendaftar | ✗ | ✓ | ✓ |
| Edit data pendaftar | ✗ | ✓ | ✓ |
| Hapus data pendaftar | ✗ | ✗ | ✓ |
| Kelola user (tambah/edit/hapus) | ✗ | ✗ | ✓ |

## Akun Awal
| Username | Password | Role |
|---|---|---|
| `admin` | `admin123` | Admin |
| `panitia` | `panitia123` | Panitia |

Ganti password setelah login pertama (menu **Kelola User → Edit**).

## Fitur Baru
- **Login / Logout** (`login.php`, `logout.php`) memakai `$_SESSION`
- Password disimpan sebagai **hash** (`password_hash`) dan dicek dengan `password_verify` —
  password asli tidak pernah tersimpan di database
- `session_regenerate_id()` setelah login (mencegah session fixation)
- **CRUD user** khusus admin: `users.php`, `form-user.php` (tambah & edit), `hapus-user.php`
- Validasi user: username unik, 3–30 karakter; password minimal 6 karakter;
  saat edit password boleh dikosongkan (tidak diganti)
- Pengaman: admin tidak bisa menghapus akunnya sendiri atau mengubah role-nya sendiri
- Halaman data pendaftar dilindungi `wajib_login()`, halaman admin dilindungi `wajib_admin()`
- Menu navigasi menyesuaikan siapa yang login

## Yang berubah dari P12
- **Database:** tabel baru `users` + 2 akun awal → jalankan ulang `database.sql`
- **Baru:** `login.php`, `logout.php`, `users.php`, `form-user.php`, `hapus-user.php`
- **fungsi.php:** `session_start()`, fungsi CRUD user, `user_login()`, `is_admin()`,
  `wajib_login()`, `wajib_admin()`, `boleh_lihat_bukti()`
- **layout.php:** menu dinamis + nama user & tombol Keluar
- **list-siswa, detail, form-edit, proses-edit:** wajib login; tombol Hapus hanya untuk admin
- **hapus.php:** khusus admin
- **bukti.php:** hanya petugas atau pendaftar yang bersangkutan

## Struktur Tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | |
| nama | VARCHAR(100) | nama petugas |
| username | VARCHAR(30), UNIQUE | untuk login |
| password | VARCHAR(255) | hash password |
| role | ENUM('admin','panitia') | hak akses |
| dibuat | DATETIME | otomatis |

## Alur Login
```
login.php (POST username, password)
  -> ambil_user_by_username()
  -> password_verify(password, hash)
  -> benar: $_SESSION['id_user'] = id  -> list-siswa.php
  -> salah: "Username atau password salah."
Halaman terlindungi -> wajib_login() / wajib_admin()
  -> belum login: dilempar ke login.php
  -> bukan admin: "Akses ditolak" (HTTP 403)
```

## Cara Menjalankan (XAMPP)
1. Start **Apache** dan **MySQL**.
2. Jalankan `database.sql` di phpMyAdmin (tab SQL) — aman walau tabel lama sudah ada.
3. Salin folder ke `C:\xampp\htdocs\`, buka `http://localhost/pertemuan-13-ppdb-user-role`.
4. Klik **Login Petugas**, masuk dengan akun di atas.
