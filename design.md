# Design: PACENOTE

## Commands
| Perintah | Fungsi | Contoh |
|----------|--------|--------|
| `add <tanggal> <jarak> <durasi>` | Menambah sesi lari baru | `add 2026-12-13 5.2 00:40` |
| `view` | Menampilkan semua sesi lari | `view` |
| `search <tanggal/bulan>` | Mencari sesi lari berdasarkan tanggal atau bulan | `search 2026-12` |
| `summary` | Menampilkan ringkasan statistik lari | `summary` |
| `delete <nomor>` | Menghapus sesi lari berdasarkan nomor | `delete 2` |
| `help` | Menampilkan daftar perintah | `help` |
| `exit` | Menyimpan dan keluar dari aplikasi | `exit` |

## Data Storage
Sesi lari disimpan di `pacenote.json`, durasi dalam menit:
```json
[{"tanggal": "2026-12-13", "jarak_km": 5.2, "durasi_menit": 40}]
```

## Code Structure
| Fungsi | Tugas | Req |
|--------|-------|-----|
| `add_run()` | Menambah sesi lari | R1 |
| `view_runs()` | Menampilkan semua sesi lari | R2 |
| `search_runs()` | Mencari sesi lari berdasarkan tanggal/bulan | R3 |
| `show_summary()` | Menghitung dan menampilkan ringkasan | R4 |
| `delete_run()` | Menghapus sesi lari berdasarkan nomor | R5 |
| `load_runs()` | Membaca `pacenote.json` saat aplikasi dibuka | R6 |
| `save_runs()` | Menulis `pacenote.json` | R6 |
| `show_help()` | Menampilkan daftar perintah | R7 |
| `parse_input()` | Memvalidasi tanggal, jarak, durasi, dan nomor | R8 |
