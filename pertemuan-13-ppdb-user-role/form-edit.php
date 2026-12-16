<?php
require 'fungsi.php';
require 'layout.php';
wajib_login();   // khusus petugas (admin/panitia)

$id    = (int) ($_GET['id'] ?? 0);
$siswa = ambil_pendaftar($id);   // data lama untuk mengisi form

tampil_header('Edit Pendaftar', 'list-siswa.php');
?>

<?php if (!$siswa): ?>
    <div class="pesan error">Data pendaftar tidak ditemukan.</div>
    <a class="tombol" href="list-siswa.php">Kembali ke Daftar</a>
<?php else: ?>
    <h2>Edit Data Pendaftar</h2>
    <p class="keterangan">Ubah data yang perlu diperbaiki, lalu klik Simpan Perubahan.</p>

    <form action="proses-edit.php" method="POST" enctype="multipart/form-data">
        <!-- id dikirim tersembunyi supaya tahu data mana yang diubah -->
        <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
        <?php include 'form-isian.php'; ?>
        <button type="submit">Simpan Perubahan</button>
        <a class="tombol tombol-sekunder" href="list-siswa.php">Batal</a>
    </form>
<?php endif; ?>

<?php tampil_footer(); ?>
