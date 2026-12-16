<?php
// =========================================================
// koneksi.php - menghubungkan PHP ke database MySQL
// Default XAMPP: user "root", password kosong.
// =========================================================
$host     = 'localhost';
$user     = 'root';
$password = '';
$database = 'ppdb_sekolah';

try {
    $db = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($db, 'utf8mb4');
    mysqli_query($db, "SET time_zone = '+07:00'");   // waktu Indonesia Barat (WIB)
} catch (mysqli_sql_exception $ex) {
    die('<h3>Gagal terhubung ke database.</h3>
         <p>Pastikan MySQL di XAMPP sudah di-Start dan file <b>database.sql</b> sudah dijalankan.</p>
         <p>Pesan: ' . htmlspecialchars($ex->getMessage()) . '</p>');
}
