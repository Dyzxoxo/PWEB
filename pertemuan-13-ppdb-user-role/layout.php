<?php
// =========================================================
// layout.php - bagian atas (header + menu) dan bawah (footer)
// yang sama di semua halaman. Menu menyesuaikan status login.
// =========================================================

function tampil_header($judul, $aktif = '') {
    $user = user_login();

    // Menu untuk semua pengunjung
    $menu = [
        'index.php'       => 'Beranda',
        'panduan.php'     => 'Panduan',
        'form-daftar.php' => 'Daftar',
    ];
    // Menu tambahan untuk petugas yang sudah login
    if ($user) {
        $menu['list-siswa.php'] = 'Pendaftar';
        if ($user['role'] == 'admin') {
            $menu['users.php'] = 'Kelola User';
        }
    }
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

            <?php if ($user): ?>
                <span class="info-user"><?= e($user['nama']) ?> <small>(<?= e($user['role']) ?>)</small></span>
                <a href="logout.php" class="tombol-keluar">Keluar</a>
            <?php else: ?>
                <a href="login.php" class="<?= $aktif == 'login.php' ? 'aktif' : 'tombol-masuk' ?>">Login Petugas</a>
            <?php endif; ?>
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
