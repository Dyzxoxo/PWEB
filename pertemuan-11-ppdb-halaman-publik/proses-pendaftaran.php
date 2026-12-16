<?php
require 'fungsi.php';
require 'layout.php';

// Halaman ini hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: form-daftar.php');
    exit;
}

// 1. Ambil data dari form
$siswa = ambil_input_siswa();

// 2. Validasi di sisi server
$error = validasi_siswa($siswa);

// 3. Kalau tidak ada error, simpan data
if (count($error) == 0) {
    $id_baru = simpan_pendaftar($siswa);
}

tampil_header('Hasil Pendaftaran', 'form-daftar.php');
?>

<?php if (count($error) > 0): ?>
    <!-- Gagal: tampilkan error dan form lagi (isian sebelumnya tetap ada) -->
    <h2>Formulir Pendaftaran</h2>
    <div class="pesan error">
        <b>Pendaftaran belum berhasil. Periksa kembali:</b>
        <ul>
            <?php foreach ($error as $pesan): ?>
                <li><?= e($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <form action="proses-pendaftaran.php" method="POST">
        <?php include 'form-isian.php'; ?>
        <button type="submit">Kirim Pendaftaran</button>
    </form>

<?php else: ?>
    <!-- Berhasil: tampilkan ringkasan data -->
    <div class="pesan sukses"><b>Pendaftaran berhasil!</b> Data kamu sudah tersimpan.</div>
    <h2>Data Pendaftaran</h2>
    <div class="tabel-wrap">
        <table class="tabel-detail">
            <tr><th>Nama Lengkap</th><td><?= e($siswa['nama']) ?></td></tr>
            <tr><th>Alamat</th><td><?= e($siswa['alamat']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($siswa['jenis_kelamin']) ?></td></tr>
            <tr><th>Agama</th><td><?= e($siswa['agama']) ?></td></tr>
            <tr><th>Sekolah Asal</th><td><?= e($siswa['sekolah_asal']) ?></td></tr>
            <tr><th>Jurusan</th><td><?= e($siswa['jurusan']) ?></td></tr>
        </table>
    </div>
    <a class="tombol" href="detail.php?id=<?= $id_baru ?>">Lihat Detail</a>
    <a class="tombol tombol-sekunder" href="list-siswa.php">Lihat Semua Pendaftar</a>
    <a class="tombol tombol-sekunder" href="form-daftar.php">Daftar Lagi</a>
<?php endif; ?>

<?php tampil_footer(); ?>
