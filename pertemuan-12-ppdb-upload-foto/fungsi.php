<?php
// =========================================================
// fungsi.php - pengaturan & fungsi bantu yang dipakai semua halaman
// =========================================================

date_default_timezone_set('Asia/Jakarta');

// Daftar jurusan: nama => deskripsi singkat
$daftar_jurusan = [
    'Rekayasa Perangkat Lunak'     => 'Belajar membuat aplikasi web, mobile, dan desktop.',
    'Teknik Komputer dan Jaringan' => 'Belajar merakit komputer, jaringan, dan server.',
    'Desain Komunikasi Visual'     => 'Belajar desain grafis, ilustrasi, dan konten multimedia.',
];

$daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

// Supaya teks dari user aman ditampilkan di HTML (mencegah XSS)
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Ambil isian form dari $_POST dan rapikan (hapus spasi berlebih)
function ambil_input_siswa() {
    return [
        'nama'          => trim($_POST['nama'] ?? ''),
        'alamat'        => trim($_POST['alamat'] ?? ''),
        'jenis_kelamin' => $_POST['jenis_kelamin'] ?? '',
        'agama'         => $_POST['agama'] ?? '',
        'sekolah_asal'  => trim($_POST['sekolah_asal'] ?? ''),
        'jurusan'       => $_POST['jurusan'] ?? '',
    ];
}

// Cek isian. Mengembalikan daftar pesan error (kosong = valid)
function validasi_siswa($s) {
    global $daftar_jurusan, $daftar_agama;
    $error = [];

    if ($s['nama'] == '')               $error[] = 'Nama lengkap wajib diisi.';
    elseif (strlen($s['nama']) > 100)   $error[] = 'Nama maksimal 100 karakter.';

    if ($s['alamat'] == '')             $error[] = 'Alamat wajib diisi.';
    elseif (strlen($s['alamat']) > 255) $error[] = 'Alamat maksimal 255 karakter.';

    if (!in_array($s['jenis_kelamin'], ['Laki-laki', 'Perempuan'])) $error[] = 'Jenis kelamin wajib dipilih.';
    if (!in_array($s['agama'], $daftar_agama))                       $error[] = 'Agama wajib dipilih.';

    if ($s['sekolah_asal'] == '')             $error[] = 'Sekolah asal wajib diisi.';
    elseif (strlen($s['sekolah_asal']) > 100) $error[] = 'Sekolah asal maksimal 100 karakter.';

    if (!array_key_exists($s['jurusan'], $daftar_jurusan)) $error[] = 'Jurusan wajib dipilih.';

    return $error;
}

// =========================================================
// Penyimpanan data di MySQL - fungsi CRUD (Create, Read, Update, Delete)
// =========================================================
require __DIR__ . '/koneksi.php';

// READ: ambil semua pendaftar (bisa dicari & difilter), terbaru di atas
function ambil_semua_pendaftar($cari = '', $jurusan = '') {
    global $db;
    $pola = '%' . $cari . '%';
    $sql  = "SELECT * FROM calon_siswa WHERE (nama LIKE ? OR sekolah_asal LIKE ?)";

    if ($jurusan != '') {
        $sql .= " AND jurusan = ?";
        $stmt = mysqli_prepare($db, $sql . " ORDER BY id DESC");
        mysqli_stmt_bind_param($stmt, 'sss', $pola, $pola, $jurusan);
    } else {
        $stmt = mysqli_prepare($db, $sql . " ORDER BY id DESC");
        mysqli_stmt_bind_param($stmt, 'ss', $pola, $pola);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// READ: ambil satu pendaftar berdasarkan id (null kalau tidak ada)
function ambil_pendaftar($id) {
    global $db;
    $stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// CREATE: simpan pendaftar baru. Mengembalikan id data yang baru dibuat.
function simpan_pendaftar($s) {
    global $db;
    // Prepared statement: tanda ? diisi belakangan -> aman dari SQL Injection
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal, jurusan, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssss',
        $s['nama'], $s['alamat'], $s['jenis_kelamin'], $s['agama'], $s['sekolah_asal'], $s['jurusan'], $s['foto']);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($db);
}

// UPDATE: ubah data pendaftar
function ubah_pendaftar($id, $s) {
    global $db;
    $sql = "UPDATE calon_siswa
            SET nama = ?, alamat = ?, jenis_kelamin = ?, agama = ?, sekolah_asal = ?, jurusan = ?, foto = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssssi',
        $s['nama'], $s['alamat'], $s['jenis_kelamin'], $s['agama'], $s['sekolah_asal'], $s['jurusan'], $s['foto'], $id);
    return mysqli_stmt_execute($stmt);
}

// DELETE: hapus data pendaftar
function hapus_pendaftar($id) {
    global $db;
    $siswa = ambil_pendaftar($id);
    if ($siswa) hapus_file_foto($siswa['foto']);   // hapus juga file fotonya

    $stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    return mysqli_stmt_execute($stmt);
}

// Hitung jumlah pendaftar di setiap jurusan (pakai GROUP BY di SQL)
function hitung_per_jurusan() {
    global $db, $daftar_jurusan;
    $hasil = array_fill_keys(array_keys($daftar_jurusan), 0);
    $query = mysqli_query($db, "SELECT jurusan, COUNT(*) AS total FROM calon_siswa GROUP BY jurusan");
    while ($baris = mysqli_fetch_assoc($query)) {
        if (isset($hasil[$baris['jurusan']])) {
            $hasil[$baris['jurusan']] = (int) $baris['total'];
        }
    }
    return $hasil;
}

// =========================================================
// Upload pas foto (P12)
// =========================================================
define('FOLDER_FOTO', __DIR__ . '/uploads/');
define('UKURAN_MAKS_FOTO', 1024 * 1024);   // 1 MB

// Cek file foto yang diunggah. Mengembalikan daftar error (kosong = valid).
// $wajib = true  -> foto harus ada (pendaftaran baru)
// $wajib = false -> boleh kosong (edit data, foto lama dipakai)
function periksa_foto($file, $wajib) {
    $error = [];

    if (!$file || $file['error'] == UPLOAD_ERR_NO_FILE) {
        if ($wajib) $error[] = 'Pas foto wajib diunggah.';
        return $error;
    }
    if ($file['error'] == UPLOAD_ERR_INI_SIZE || $file['size'] > UKURAN_MAKS_FOTO) {
        $error[] = 'Ukuran pas foto maksimal 1 MB.';
        return $error;
    }
    if ($file['error'] != UPLOAD_ERR_OK) {
        $error[] = 'Upload pas foto gagal, silakan coba lagi.';
        return $error;
    }

    // Cek isi file benar-benar gambar JPG/PNG (bukan cuma dari nama file)
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png'])) {
        $error[] = 'Pas foto harus berupa gambar JPG atau PNG.';
    }
    return $error;
}

// Ada file foto baru yang diunggah?
function ada_foto_baru($file) {
    return $file && $file['error'] == UPLOAD_ERR_OK;
}

// Pindahkan foto ke folder uploads/ dengan nama baru yang unik.
// Mengembalikan nama file yang disimpan.
function simpan_foto($file) {
    $info      = getimagesize($file['tmp_name']);
    $ekstensi  = $info['mime'] == 'image/png' ? 'png' : 'jpg';
    $nama_baru = 'foto_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;

    move_uploaded_file($file['tmp_name'], FOLDER_FOTO . $nama_baru);
    return $nama_baru;
}

// Hapus file foto dari folder uploads/
function hapus_file_foto($nama_file) {
    $path = FOLDER_FOTO . basename((string) $nama_file);
    if ($nama_file != '' && is_file($path)) {
        unlink($path);
    }
}

// Nomor pendaftaran, contoh: PPDB-0007
function nomor_pendaftaran($id) {
    return 'PPDB-' . sprintf('%04d', $id);
}
