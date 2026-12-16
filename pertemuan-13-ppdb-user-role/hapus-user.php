<?php
require 'fungsi.php';
require 'layout.php';
wajib_admin();

$saya = user_login();

// Langkah 2: konfirmasi ditekan (POST) -> hapus
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id != $saya['id']) {        // tidak boleh menghapus akun sendiri
        hapus_user($id);
    }
    header('Location: users.php?pesan=dihapus');
    exit;
}

// Langkah 1: tampilkan konfirmasi
$id   = (int) ($_GET['id'] ?? 0);
$user = ambil_user($id);

tampil_header('Hapus User', 'users.php');
?>

<?php if (!$user): ?>
    <div class="pesan error">User tidak ditemukan.</div>
    <a class="tombol" href="users.php">Kembali</a>
<?php elseif ($user['id'] == $saya['id']): ?>
    <div class="pesan error">Kamu tidak bisa menghapus akunmu sendiri.</div>
    <a class="tombol" href="users.php">Kembali</a>
<?php else: ?>
    <h2>Hapus User</h2>
    <div class="kotak-peringatan">
        <p style="margin-top:0">Yakin ingin menghapus user berikut? User ini tidak akan bisa login lagi.</p>
        <p style="margin-bottom:0">
            <b><?= e($user['nama']) ?></b> (<?= e($user['username']) ?>) &middot; <?= e($daftar_role[$user['role']]) ?>
        </p>
    </div>
    <form method="POST" action="hapus-user.php">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <button type="submit" class="tombol-bahaya">Ya, Hapus</button>
        <a class="tombol tombol-sekunder" href="users.php">Batal</a>
    </form>
<?php endif; ?>

<?php tampil_footer(); ?>
