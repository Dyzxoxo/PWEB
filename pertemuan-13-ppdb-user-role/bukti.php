<?php
require 'fungsi.php';
require 'layout.php';

$id    = (int) ($_GET['id'] ?? 0);

// Hanya petugas atau pendaftar yang bersangkutan yang boleh melihat bukti
$siswa = boleh_lihat_bukti($id) ? ambil_pendaftar($id) : null;
$baru  = isset($_GET['baru']);   // true kalau baru saja mendaftar

tampil_header('Bukti Pendaftaran', 'form-daftar.php');
?>

<?php if (!$siswa): ?>
    <div class="pesan error">Bukti pendaftaran tidak ditemukan atau kamu tidak punya akses.</div>
    <a class="tombol" href="index.php">Kembali ke Beranda</a>
<?php else: ?>

    <?php if ($baru): ?>
        <div class="pesan sukses tidak-dicetak">
            <b>Pendaftaran berhasil!</b> Simpan atau cetak bukti pendaftaran di bawah ini.
        </div>
    <?php endif; ?>

    <!-- Kartu bukti pendaftaran (bagian ini yang ikut dicetak) -->
    <div class="bukti">
        <div class="bukti-kepala">
            <div>
                <div class="bukti-sekolah">SMK Nusantara</div>
                <div>Bukti Pendaftaran Peserta Didik Baru 2026/2027</div>
            </div>
            <div class="bukti-nomor"><?= nomor_pendaftaran($siswa['id']) ?></div>
        </div>

        <div class="bukti-isi">
            <img class="foto-besar" src="uploads/<?= e($siswa['foto']) ?>" alt="Pas foto">
            <table class="tabel-detail">
                <tr><th>Nama Lengkap</th><td><?= e($siswa['nama']) ?></td></tr>
                <tr><th>Alamat</th><td><?= e($siswa['alamat']) ?></td></tr>
                <tr><th>Jenis Kelamin</th><td><?= e($siswa['jenis_kelamin']) ?></td></tr>
                <tr><th>Agama</th><td><?= e($siswa['agama']) ?></td></tr>
                <tr><th>Sekolah Asal</th><td><?= e($siswa['sekolah_asal']) ?></td></tr>
                <tr><th>Jurusan</th><td><?= e($siswa['jurusan']) ?></td></tr>
                <tr><th>Tanggal Daftar</th><td><?= date('d-m-Y H:i', strtotime($siswa['waktu_daftar'])) ?> WIB</td></tr>
            </table>
        </div>

        <p class="bukti-catatan">
            Simpan bukti ini dan bawa saat verifikasi data. Pengumuman hasil seleksi: 20 Februari 2027.
        </p>
    </div>

    <div class="tidak-dicetak">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a class="tombol tombol-sekunder" href="index.php">Kembali ke Beranda</a>
    </div>
<?php endif; ?>

<?php tampil_footer(); ?>
