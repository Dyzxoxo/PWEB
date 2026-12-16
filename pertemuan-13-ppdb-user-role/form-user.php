<?php
require 'fungsi.php';
require 'layout.php';
wajib_admin();

// Mode: tambah (tanpa ?id) atau edit (form-user.php?id=...)
$id       = isset($_GET['id']) ? (int) $_GET['id'] : null;
$mode_edit = $id !== null;
$saya     = user_login();
$error    = [];

if ($mode_edit) {
    $data = ambil_user($id);
    if (!$data) {
        header('Location: users.php');
        exit;
    }
} else {
    $data = ['nama' => '', 'username' => '', 'role' => 'panitia'];
}

// Edit akun sendiri: role tidak boleh diubah (supaya admin tidak mengunci dirinya sendiri)
$akun_sendiri = $mode_edit && $id == $saya['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'role'     => $akun_sendiri ? $data['role'] : ($_POST['role'] ?? ''),
    ];
    $error = validasi_user($input, $id);

    if (count($error) == 0) {
        if ($mode_edit) {
            ubah_user($id, $input);
            header('Location: users.php?pesan=diubah');
        } else {
            simpan_user($input);
            header('Location: users.php?pesan=ditambah');
        }
        exit;
    }
    $data = array_merge($data, $input);   // tampilkan lagi isian yang tadi diketik
}

tampil_header($mode_edit ? 'Edit User' : 'Tambah User', 'users.php');
?>

<h2><?= $mode_edit ? 'Edit User' : 'Tambah User Baru' ?></h2>

<?php if (count($error) > 0): ?>
    <div class="pesan error">
        <b>Data belum disimpan:</b>
        <ul>
            <?php foreach ($error as $pesan): ?>
                <li><?= e($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="form-grid">
        <div>
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" maxlength="100" value="<?= e($data['nama']) ?>" required>
        </div>
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="30" value="<?= e($data['username']) ?>" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6"
                   placeholder="<?= $mode_edit ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter' ?>"
                   <?= $mode_edit ? '' : 'required' ?>>
        </div>
        <div>
            <label for="role">Role</label>
            <select id="role" name="role" <?= $akun_sendiri ? 'disabled' : '' ?>>
                <?php foreach ($daftar_role as $kode => $label): ?>
                    <option value="<?= $kode ?>" <?= $data['role'] == $kode ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($akun_sendiri): ?>
                <small class="keterangan">Role akunmu sendiri tidak bisa diubah.</small>
            <?php endif; ?>
        </div>
    </div>

    <button type="submit"><?= $mode_edit ? 'Simpan Perubahan' : 'Tambah User' ?></button>
    <a class="tombol tombol-sekunder" href="users.php">Batal</a>
</form>

<?php tampil_footer(); ?>
