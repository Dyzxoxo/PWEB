# Design: PACENOTE

## Perintah (Commands)
| Perintah | Fungsi | Contoh |
|----------|--------|--------|
| `add <tanggal> <jarak> <durasi>` | Menambah sesi lari baru | `add 2026-12-13 5.2 00:40` |
| `view` | Menampilkan semua sesi lari | `view` |
| `search <tanggal/bulan>` | Mencari sesi lari berdasarkan tanggal atau bulan | `search 2026-12` |
| `summary` | Menampilkan ringkasan statistik lari | `summary` |
| `delete <nomor>` | Menghapus sesi lari berdasarkan nomor | `delete 2` |
| `help` | Menampilkan daftar perintah | `help` |
| `exit` | Keluar dari aplikasi | `exit` |

## Penyimpanan Data
Data disimpan di file `pacenote.json` dalam bentuk daftar (list) JSON.
Durasi disimpan dalam **menit** (angka bulat) agar mudah dihitung pada `summary`.

```json
[
  {"tanggal": "2026-12-13", "jarak_km": 5.2, "durasi_menit": 40},
  {"tanggal": "2026-12-10", "jarak_km": 3.0, "durasi_menit": 22}
]
```

- File dimuat saat aplikasi dibuka; jika belum ada, aplikasi mulai dengan daftar kosong.
- File disimpan ulang setiap ada data yang ditambah atau dihapus.
- Nomor sesi lari = urutan pada daftar setelah diurutkan berdasarkan tanggal (dimulai dari 1).

## Struktur Kode
File: `src/pacenote.py`

| Fungsi | Tugas | Req |
|--------|-------|-----|
| `main()` | Loop menu utama, membaca perintah pengguna | R7 |
| `show_help()` | Menampilkan daftar perintah | R7 |
| `parse_date(text)` | Memvalidasi tanggal `YYYY-MM-DD` | R1, R8 |
| `parse_distance(text)` | Memvalidasi jarak (angka > 0) | R1, R8 |
| `parse_duration(text)` | Mengubah `HH:MM` menjadi menit, memvalidasi > 0 | R1, R8 |
| `add_run(args)` | Menambah sesi lari | R1 |
| `view_runs()` | Menampilkan semua sesi lari | R2 |
| `delete_run(args)` | Menghapus sesi lari berdasarkan nomor | R5, R8 |
| `load_runs()` | Memuat data dari `pacenote.json` | R6 |
| `save_runs()` | Menyimpan data ke `pacenote.json` | R6 |
| `search_runs(args)` | Mencari sesi lari berdasarkan tanggal/bulan | R3, R8 |
| `show_summary()` | Menghitung dan menampilkan ringkasan | R4 |
| `format_duration(menit)` | Mengubah menit menjadi `HH:MM` untuk ditampilkan | R2, R4 |
