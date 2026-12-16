<?php
// =========================================================
// layout.php - bagian atas (header + menu) dan bawah (footer)
// yang sama di semua halaman, supaya tidak ditulis berulang.
// =========================================================

function tampil_header($judul, $aktif = '') {
    $menu = [
        'index.php'       => 'Beranda',
        'panduan.php'     => 'Panduan',
        'form-daftar.php' => 'Daftar',
        'list-siswa.php'  => 'Pendaftar',
    ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - PPDB SMK Nusantara</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-isi">
        <div class="logo">PPDB <span>SMK Nusantara</span></div>
        <nav>
            <?php foreach ($menu as $link => $label): ?>
                <a href="<?= $link ?>" class="<?= $link == $aktif ? 'aktif' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main>
<div class="container">
<?php
}

function tampil_footer() {
?>
</div>
</main>
<footer>&copy; <?= date('Y') ?> PPDB SMK Nusantara &middot; Tugas Pemrograman Web</footer>
</body>
</html>
<?php
}
