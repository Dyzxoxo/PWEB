<?php
require 'fungsi.php';
require 'layout.php';
tampil_header('Panduan Pendaftaran', 'panduan.php');
?>

<h2>Panduan Pendaftaran</h2>
<p class="keterangan">Baca panduan ini sebelum mengisi formulir pendaftaran.</p>

<h3>Syarat Pendaftaran</h3>
<ul>
    <li>Lulusan SMP/MTs atau sederajat.</li>
    <li>Mengisi formulir pendaftaran dengan data yang benar.</li>
    <li>Memilih satu jurusan yang diminati.</li>
    <li>Menyiapkan pas foto formal ukuran 3x4 (file JPG/PNG, maksimal 1 MB).</li>
</ul>

<h3>Langkah-langkah Mendaftar</h3>
<ol class="langkah">
    <li>Baca panduan ini sampai selesai.</li>
    <li>Klik menu <b>Daftar</b> di bagian atas halaman.</li>
    <li>Isi nama lengkap, alamat, jenis kelamin, agama, dan sekolah asal.</li>
    <li>Pilih jurusan yang kamu minati.</li>
    <li>Unggah <b>pas foto</b> formal (JPG/PNG, maksimal 1 MB, rasio 3x4).</li>
    <li>Klik tombol <b>Kirim Pendaftaran</b>.</li>
    <li>Simpan atau cetak <b>bukti pendaftaran</b> yang muncul.</li>
</ol>

<h3>Jadwal</h3>
<div class="tabel-wrap">
    <table>
        <tr><th>Kegiatan</th><th>Tanggal</th></tr>
        <tr><td>Pendaftaran online</td><td>1 Desember 2026 - 31 Januari 2027</td></tr>
        <tr><td>Verifikasi data</td><td>1 - 14 Februari 2027</td></tr>
        <tr><td>Pengumuman hasil</td><td>20 Februari 2027</td></tr>
        <tr><td>Daftar ulang</td><td>21 - 28 Februari 2027</td></tr>
    </table>
</div>

<h3>Pilihan Jurusan</h3>
<div class="kartu-grid">
    <?php foreach ($daftar_jurusan as $nama_jurusan => $deskripsi): ?>
        <div class="kartu">
            <h4><?= e($nama_jurusan) ?></h4>
            <p><?= e($deskripsi) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<a class="tombol" href="form-daftar.php">Mulai Daftar</a>

<?php tampil_footer(); ?>
