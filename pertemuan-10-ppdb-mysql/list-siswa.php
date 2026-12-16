<?php
require 'fungsi.php';
require 'layout.php';

$pendaftar = ambil_semua_pendaftar();

tampil_header('Daftar Pendaftar', 'list-siswa.php');
?>

<h2>Daftar Calon Siswa</h2>
<p class="keterangan">Total: <b><?= count($pendaftar) ?></b> pendaftar</p>

<div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Sekolah Asal</th>
            <th>Jurusan</th>
        </tr>

        <?php if (count($pendaftar) == 0): ?>
            <tr><td colspan="7">Belum ada pendaftar.</td></tr>
        <?php endif; ?>

        <?php foreach ($pendaftar as $i => $siswa): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($siswa['nama']) ?></td>
                <td><?= e($siswa['alamat']) ?></td>
                <td><?= e($siswa['jenis_kelamin']) ?></td>
                <td><?= e($siswa['agama']) ?></td>
                <td><?= e($siswa['sekolah_asal']) ?></td>
                <td><span class="badge"><?= e($siswa['jurusan'] ?? '-') ?></span></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<a class="tombol" href="form-daftar.php">+ Tambah Pendaftar</a>

<?php tampil_footer(); ?>
