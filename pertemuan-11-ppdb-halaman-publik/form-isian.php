<?php
// =========================================================
// form-isian.php - kolom-kolom formulir calon siswa.
// Dipakai ulang oleh beberapa halaman. Variabel $siswa berisi
// nilai awal kolom (kosong untuk pendaftaran baru).
// =========================================================
$s = $siswa ?? [];
?>
<div class="form-grid">
    <div class="penuh">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" maxlength="100"
               placeholder="Contoh: Budi Santoso" value="<?= e($s['nama'] ?? '') ?>" required>
    </div>

    <div class="penuh">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" maxlength="255"
                  placeholder="Nama jalan, nomor rumah, kota" required><?= e($s['alamat'] ?? '') ?></textarea>
    </div>

    <div>
        <label>Jenis Kelamin</label>
        <div class="radio-grup">
            <?php foreach (['Laki-laki', 'Perempuan'] as $jk): ?>
                <label>
                    <input type="radio" name="jenis_kelamin" value="<?= $jk ?>"
                        <?= ($s['jenis_kelamin'] ?? '') == $jk ? 'checked' : '' ?> required>
                    <?= $jk ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <div>
        <label for="agama">Agama</label>
        <select id="agama" name="agama" required>
            <option value="">-- Pilih Agama --</option>
            <?php foreach ($daftar_agama as $agama): ?>
                <option <?= ($s['agama'] ?? '') == $agama ? 'selected' : '' ?>><?= $agama ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label for="sekolah_asal">Sekolah Asal</label>
        <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="100"
               placeholder="Contoh: SMP Negeri 1 Surabaya" value="<?= e($s['sekolah_asal'] ?? '') ?>" required>
    </div>

    <div>
        <label for="jurusan">Pilihan Jurusan</label>
        <select id="jurusan" name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <?php foreach ($daftar_jurusan as $nama_jurusan => $deskripsi): ?>
                <option value="<?= e($nama_jurusan) ?>" <?= ($s['jurusan'] ?? '') == $nama_jurusan ? 'selected' : '' ?>>
                    <?= e($nama_jurusan) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
