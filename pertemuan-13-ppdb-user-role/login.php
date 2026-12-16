<?php
require 'fungsi.php';
require 'layout.php';

// Sudah login? langsung ke daftar pendaftar
if (user_login()) {
    header('Location: list-siswa.php');
    exit;
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = ambil_user_by_username($username);

    // password_verify mencocokkan password yang diketik dengan hash di database
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);          // ganti ID sesi supaya lebih aman
        $_SESSION['id_user'] = $user['id'];   // tandai sudah login
        header('Location: list-siswa.php');
        exit;
    }
    $error = 'Username atau password salah.';
}

$daftar_pesan = [
    'perlu_login' => 'Silakan login terlebih dahulu untuk membuka halaman tersebut.',
    'keluar'      => 'Kamu sudah keluar. Sampai jumpa!',
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? '';

tampil_header('Login Petugas', 'login.php');
?>

<div class="kotak-login">
    <h2>Login Petugas</h2>
    <p class="keterangan">Khusus Admin dan Panitia PPDB. Calon siswa tidak perlu login untuk mendaftar.</p>

    <?php if ($pesan): ?>
        <div class="pesan sukses"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="pesan error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" style="width:100%">Masuk</button>
    </form>
</div>

<?php tampil_footer(); ?>
