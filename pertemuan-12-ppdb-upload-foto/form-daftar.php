<?php
require 'fungsi.php';
require 'layout.php';
tampil_header('Formulir Pendaftaran', 'form-daftar.php');
?>

<h2>Formulir Pendaftaran</h2>
<p class="keterangan">Isi data dengan benar. Semua kolom wajib diisi.</p>

<!-- enctype multipart/form-data WAJIB supaya file foto ikut terkirim -->
<form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
    <?php include 'form-isian.php'; ?>
    <button type="submit">Kirim Pendaftaran</button>
</form>

<?php tampil_footer(); ?>
