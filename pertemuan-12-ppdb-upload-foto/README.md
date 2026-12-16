# PPDB SMK Nusantara — Pertemuan 12 (Upload Pas Foto Pelengkap)

Lanjutan Pertemuan 11. Calon siswa sekarang wajib mengunggah **pas foto**,
dan setelah mendaftar mendapat **bukti pendaftaran** yang bisa dicetak / disimpan PDF.

## Fitur Baru
- Upload pas foto saat mendaftar (wajib), dengan **pratinjau** sebelum dikirim
- Validasi foto di server: hanya **JPG/PNG**, maksimal **1 MB**, isi file dicek benar-benar gambar
- Foto disimpan di folder `uploads/` dengan **nama unik**, database hanya menyimpan nama filenya
- Foto tampil di daftar pendaftar (thumbnail) dan halaman detail
- Edit data: foto boleh diganti atau dibiarkan; foto lama otomatis dihapus jika diganti
- Hapus data: file foto ikut dihapus
- Halaman **bukti pendaftaran** (`bukti.php`) dengan nomor pendaftaran, siap cetak

## Yang berubah dari P11
- **Baru:** `bukti.php`, folder `uploads/` (+ `.htaccess` agar file PHP tidak bisa dijalankan di sana)
- **Database:** kolom baru `foto VARCHAR(255)` di tabel `calon_siswa` → jalankan ulang `database.sql`
- **fungsi.php:** `periksa_foto()`, `simpan_foto()`, `hapus_file_foto()`, `nomor_pendaftaran()`;
  INSERT/UPDATE ikut menyimpan kolom `foto`
- **form-isian.php:** input file + pratinjau foto
- **Semua form:** `enctype="multipart/form-data"` (wajib untuk upload file)
- **proses-pendaftaran.php / proses-edit.php:** validasi & simpan foto
- **list-siswa.php / detail.php:** menampilkan foto

## Alur Upload
```
form (enctype multipart) --POST--> proses-pendaftaran.php
   $_FILES['foto']  -> periksa_foto()   (ukuran, tipe, benar gambar?)
                    -> simpan_foto()    (move_uploaded_file ke uploads/foto_xxx.jpg)
   nama file        -> INSERT INTO calon_siswa (..., foto)
   -> redirect ke bukti.php?id=...
```

## Cara Menjalankan (XAMPP)
1. Start **Apache** dan **MySQL**.
2. Jalankan `database.sql` di phpMyAdmin (tab SQL) — aman walau tabel lama sudah ada.
3. Salin folder ke `C:\xampp\htdocs\`, buka `http://localhost/pertemuan-12-ppdb-upload-foto`.
4. Pastikan folder `uploads/` ikut tersalin.
