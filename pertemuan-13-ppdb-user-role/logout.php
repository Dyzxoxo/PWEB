<?php
require 'fungsi.php';

// Hapus semua data sesi -> user keluar
$_SESSION = [];
session_destroy();

header('Location: login.php?pesan=keluar');
exit;
