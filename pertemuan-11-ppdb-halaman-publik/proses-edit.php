<?php
require 'fungsi.php';
require 'layout.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: list-siswa.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

// Pastikan datanya memang ada
if (!ambil_pendaftar($id)) {
    header('Location: list-siswa.php');
    exit;
}

// Ambil & validasi isian (fungsi yang sama dengan pendaftaran)
$siswa = ambil_input_siswa();
$error = validasi_siswa($siswa);

if (count($error) == 0) {
    ubah_pendaftar($id, $siswa);
    // Post/Redirect/Get: pindah halaman supaya data tidak terkirim ulang saat refresh
    header('Location: list-siswa.php?pesan=diubah');
    exit;
}

// Kalau ada error, tampilkan lagi form edit beserta pesannya
tampil_header('Edit Pendaftar', 'list-siswa.php');
?>

<h2>Edit Data Pendaftar</h2>
<div class="pesan error">
    <b>Perubahan belum disimpan. Periksa kembali:</b>
    <ul>
        <?php foreach ($error as $pesan): ?>
            <li><?= e($pesan) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<form action="proses-edit.php" method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">
    <?php include 'form-isian.php'; ?>
    <button type="submit">Simpan Perubahan</button>
    <a class="tombol tombol-sekunder" href="list-siswa.php">Batal</a>
</form>

<?php tampil_footer(); ?>
