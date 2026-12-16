<?php
require 'fungsi.php';
require 'layout.php';

$jumlah      = count(ambil_semua_pendaftar());
$per_jurusan = hitung_per_jurusan();

tampil_header('Beranda', 'index.php');
?>

<section class="hero">
    <span class="badge">Tahun Ajaran 2026/2027</span>
    <h2>Penerimaan Peserta Didik Baru</h2>
    <p>Daftarkan dirimu secara online di SMK Nusantara. Pilih jurusan sesuai minat
       dan mulai perjalananmu menuju dunia kerja dan industri.</p>
    <a class="tombol" href="form-daftar.php">Daftar Sekarang</a>
    <a class="tombol tombol-sekunder" href="panduan.php">Baca Panduan</a>
</section>

<h3>Statistik Pendaftar</h3>
<div class="kartu-grid">
    <div class="kartu kartu-utama">
        <p>Total Pendaftar</p>
        <div class="angka"><?= $jumlah ?></div>
    </div>
    <?php foreach ($per_jurusan as $nama_jurusan => $total): ?>
        <div class="kartu">
            <p><?= e($nama_jurusan) ?></p>
            <div class="angka"><?= $total ?></div>
        </div>
    <?php endforeach; ?>
</div>

<h3>Jurusan yang Tersedia</h3>
<div class="kartu-grid">
    <?php foreach ($daftar_jurusan as $nama_jurusan => $deskripsi): ?>
        <div class="kartu">
            <h4><?= e($nama_jurusan) ?></h4>
            <p><?= e($deskripsi) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php tampil_footer(); ?>
