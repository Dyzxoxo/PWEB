<?php
require 'fungsi.php';
require 'layout.php';
wajib_admin();   // hanya admin

$users = ambil_semua_user();
$saya  = user_login();

$daftar_pesan = [
    'ditambah' => 'User baru berhasil ditambahkan.',
    'diubah'   => 'Data user berhasil diubah.',
    'dihapus'  => 'User berhasil dihapus.',
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? '';

tampil_header('Kelola User', 'users.php');
?>

<div class="judul-bar">
    <h2>Kelola User Petugas</h2>
    <a class="tombol" href="form-user.php">+ Tambah User</a>
</div>
<p class="keterangan" style="margin-top:8px">
    <b>Admin</b>: kelola semua data pendaftar dan akun user. &nbsp;
    <b>Panitia</b>: melihat dan mengedit data pendaftar.
</p>

<?php if ($pesan): ?>
    <div class="pesan sukses"><?= e($pesan) ?></div>
<?php endif; ?>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <?= e($u['nama']) ?>
                    <?php if ($u['id'] == $saya['id']): ?><small class="keterangan">(kamu)</small><?php endif; ?>
                </td>
                <td><?= e($u['username']) ?></td>
                <td><span class="badge role-<?= e($u['role']) ?>"><?= e($daftar_role[$u['role']] ?? $u['role']) ?></span></td>
                <td><?= date('d-m-Y', strtotime($u['dibuat'])) ?></td>
                <td class="aksi">
                    <a class="tombol tombol-kecil" href="form-user.php?id=<?= $u['id'] ?>">Edit</a>
                    <?php if ($u['id'] != $saya['id']): ?>
                        <a class="tombol tombol-kecil tombol-bahaya" href="hapus-user.php?id=<?= $u['id'] ?>">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php tampil_footer(); ?>
