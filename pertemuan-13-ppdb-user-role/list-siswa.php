<?php
require 'fungsi.php';
require 'layout.php';
wajib_login();   // khusus petugas (admin/panitia)

// Ambil kata kunci pencarian & filter jurusan dari URL (method GET)
$cari    = trim($_GET['cari'] ?? '');
$jurusan = $_GET['jurusan'] ?? '';
if (!array_key_exists($jurusan, $daftar_jurusan)) $jurusan = '';

$pendaftar = ambil_semua_pendaftar($cari, $jurusan);

// Pesan setelah edit / hapus (dikirim lewat ?pesan=...)
$daftar_pesan = [
    'diubah'  => 'Data pendaftar berhasil diubah.',
    'dihapus' => 'Data pendaftar berhasil dihapus.',
];
$pesan = $daftar_pesan[$_GET['pesan'] ?? ''] ?? '';

tampil_header('Daftar Pendaftar', 'list-siswa.php');
?>

<div class="judul-bar">
    <h2>Daftar Calon Siswa</h2>
    <a class="tombol" href="form-daftar.php">+ Tambah Pendaftar</a>
</div>

<?php if ($pesan): ?>
    <div class="pesan sukses" style="margin-top:14px"><?= e($pesan) ?></div>
<?php endif; ?>

<!-- Form pencarian (GET supaya kata kunci terlihat di URL) -->
<form class="filter" method="GET" action="list-siswa.php">
    <input type="text" name="cari" placeholder="Cari nama atau sekolah asal..." value="<?= e($cari) ?>">
    <select name="jurusan">
        <option value="">Semua Jurusan</option>
        <?php foreach ($daftar_jurusan as $nama_jurusan => $deskripsi): ?>
            <option value="<?= e($nama_jurusan) ?>" <?= $jurusan == $nama_jurusan ? 'selected' : '' ?>>
                <?= e($nama_jurusan) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Cari</button>
    <?php if ($cari != '' || $jurusan != ''): ?>
        <a class="tombol tombol-sekunder" href="list-siswa.php">Reset</a>
    <?php endif; ?>
</form>

<p class="keterangan" style="margin-top:12px">Menampilkan <b><?= count($pendaftar) ?></b> pendaftar</p>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Sekolah Asal</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php if (count($pendaftar) == 0): ?>
            <tr><td colspan="7">Tidak ada data pendaftar.</td></tr>
        <?php endif; ?>

        <?php foreach ($pendaftar as $i => $siswa): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <?php if ($siswa['foto'] != ''): ?>
                        <img class="foto-kecil" src="uploads/<?= e($siswa['foto']) ?>" alt="">
                    <?php else: ?>
                        <span class="foto-kecil kosong"></span>
                    <?php endif; ?>
                </td>
                <td><?= e($siswa['nama']) ?></td>
                <td><?= e($siswa['jenis_kelamin']) ?></td>
                <td><?= e($siswa['sekolah_asal']) ?></td>
                <td><span class="badge"><?= e($siswa['jurusan']) ?></span></td>
                <td class="aksi">
                    <a class="tombol tombol-kecil tombol-sekunder" href="detail.php?id=<?= $siswa['id'] ?>">Detail</a>
                    <a class="tombol tombol-kecil" href="form-edit.php?id=<?= $siswa['id'] ?>">Edit</a>
                    <?php if (is_admin()): ?>
                        <a class="tombol tombol-kecil tombol-bahaya" href="hapus.php?id=<?= $siswa['id'] ?>">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php tampil_footer(); ?>
