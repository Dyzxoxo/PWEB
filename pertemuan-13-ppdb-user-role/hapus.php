<?php
require 'fungsi.php';
require 'layout.php';
wajib_admin();   // menghapus data hanya boleh admin

// Langkah 2: user menekan tombol "Ya, Hapus" (method POST) -> hapus data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    hapus_pendaftar($id);
    header('Location: list-siswa.php?pesan=dihapus');
    exit;
}

// Langkah 1: tampilkan halaman konfirmasi dulu
$id    = (int) ($_GET['id'] ?? 0);
$siswa = ambil_pendaftar($id);

tampil_header('Hapus Pendaftar', 'list-siswa.php');
?>

<?php if (!$siswa): ?>
    <div class="pesan error">Data pendaftar tidak ditemukan.</div>
    <a class="tombol" href="list-siswa.php">Kembali ke Daftar</a>
<?php else: ?>
    <h2>Hapus Data Pendaftar</h2>
    <div class="kotak-peringatan">
        <p style="margin-top:0">Yakin ingin menghapus data berikut? <b>Data yang dihapus tidak bisa dikembalikan.</b></p>
        <p style="margin-bottom:0">
            <b><?= e($siswa['nama']) ?></b><br>
            <?= e($siswa['sekolah_asal']) ?> &middot; <?= e($siswa['jurusan']) ?>
        </p>
    </div>

    <form action="hapus.php" method="POST">
        <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
        <button type="submit" class="tombol-bahaya">Ya, Hapus</button>
        <a class="tombol tombol-sekunder" href="list-siswa.php">Batal</a>
    </form>
<?php endif; ?>

<?php tampil_footer(); ?>
