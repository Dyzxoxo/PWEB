<?php
require 'fungsi.php';
require 'layout.php';

// Halaman ini hanya boleh dibuka lewat pengiriman form (POST)
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: form-daftar.php');
    exit;
}

// 1. Ambil data dari form, termasuk file foto ($_FILES)
$siswa = ambil_input_siswa();
$file  = $_FILES['foto'] ?? null;

// 2. Validasi isian + validasi foto (foto wajib untuk pendaftaran baru)
$error = array_merge(validasi_siswa($siswa), periksa_foto($file, true));

// 3. Kalau semua valid: simpan foto ke uploads/, lalu simpan data ke database
if (count($error) == 0) {
    $siswa['foto'] = simpan_foto($file);
    $id_baru = simpan_pendaftar($siswa);

    // Ingat di sesi: pengunjung ini boleh melihat bukti miliknya sendiri
    $_SESSION['bukti_saya'][] = $id_baru;

    // Langsung tampilkan bukti pendaftaran
    header('Location: bukti.php?id=' . $id_baru . '&baru=1');
    exit;
}

// Kalau ada error: tampilkan pesan dan form lagi (isian teks tetap terisi)
tampil_header('Formulir Pendaftaran', 'form-daftar.php');
?>

<h2>Formulir Pendaftaran</h2>
<div class="pesan error">
    <b>Pendaftaran belum berhasil. Periksa kembali:</b>
    <ul>
        <?php foreach ($error as $pesan): ?>
            <li><?= e($pesan) ?></li>
        <?php endforeach; ?>
    </ul>
    <small>Catatan: demi keamanan, browser tidak mengingat file. Pilih ulang pas fotomu.</small>
</div>

<form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
    <?php include 'form-isian.php'; ?>
    <button type="submit">Kirim Pendaftaran</button>
</form>

<?php tampil_footer(); ?>
