<?php
require 'fungsi.php';
require 'layout.php';
wajib_login();   // khusus petugas (admin/panitia)

// Ambil id dari URL, contoh: detail.php?id=3
$id    = (int) ($_GET['id'] ?? 0);
$siswa = ambil_pendaftar($id);

tampil_header('Detail Pendaftar', 'list-siswa.php');
?>

<?php if (!$siswa): ?>
    <div class="pesan error">Data pendaftar tidak ditemukan.</div>
    <a class="tombol" href="list-siswa.php">Kembali ke Daftar</a>
<?php else: ?>
    <h2>Detail Pendaftar</h2>
    <p class="keterangan">Nomor pendaftaran: <b><?= nomor_pendaftaran($siswa['id']) ?></b></p>

    <div class="detail-grid">
        <img class="foto-besar" src="uploads/<?= e($siswa['foto']) ?>" alt="Pas foto <?= e($siswa['nama']) ?>">
        <table class="tabel-detail">
            <tr><th>Nama Lengkap</th><td><?= e($siswa['nama']) ?></td></tr>
            <tr><th>Alamat</th><td><?= e($siswa['alamat']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($siswa['jenis_kelamin']) ?></td></tr>
            <tr><th>Agama</th><td><?= e($siswa['agama']) ?></td></tr>
            <tr><th>Sekolah Asal</th><td><?= e($siswa['sekolah_asal']) ?></td></tr>
            <tr><th>Jurusan</th><td><span class="badge"><?= e($siswa['jurusan']) ?></span></td></tr>
            <tr><th>Waktu Daftar</th><td><?= date('d-m-Y H:i', strtotime($siswa['waktu_daftar'])) ?></td></tr>
        </table>
    </div>

    <a class="tombol" href="bukti.php?id=<?= $siswa['id'] ?>">Bukti Pendaftaran</a>
    <a class="tombol" href="form-edit.php?id=<?= $siswa['id'] ?>">Edit</a>
    <?php if (is_admin()): ?>
        <a class="tombol tombol-bahaya" href="hapus.php?id=<?= $siswa['id'] ?>">Hapus</a>
    <?php endif; ?>
    <a class="tombol tombol-sekunder" href="list-siswa.php">Kembali</a>
<?php endif; ?>

<?php tampil_footer(); ?>
