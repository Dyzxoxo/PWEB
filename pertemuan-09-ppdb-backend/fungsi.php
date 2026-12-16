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
// Penyimpanan data (P9: masih memakai file JSON)
// =========================================================
$file_data = __DIR__ . '/data/pendaftar.json';

function ambil_semua_pendaftar() {
    global $file_data;
    if (!file_exists($file_data)) return [];
    $data = json_decode(file_get_contents($file_data), true);
    return is_array($data) ? $data : [];
}

function simpan_pendaftar($s) {
    global $file_data;
    $semua = ambil_semua_pendaftar();
    $s['waktu_daftar'] = date('Y-m-d H:i:s');
    $semua[] = $s;
    file_put_contents($file_data, json_encode($semua, JSON_PRETTY_PRINT));
}

// Hitung jumlah pendaftar di setiap jurusan
function hitung_per_jurusan() {
    global $daftar_jurusan;
    $hasil = array_fill_keys(array_keys($daftar_jurusan), 0);
    foreach (ambil_semua_pendaftar() as $siswa) {
        $j = $siswa['jurusan'] ?? '';
        if (isset($hasil[$j])) $hasil[$j]++;
    }
    return $hasil;
}
