<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'juan123');
define('DB_NAME', 'ppa');
define('DB_PORT', 3306);

// Buat koneksi
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Cek koneksi
if ($koneksi->connect_error) {
    error_log("Koneksi gagal: " . $koneksi->connect_error); // Catat ke log server
    die("Terjadi kesalahan sistem. Silakan coba lagi nanti."); // Pesan umum ke user
}

// Set charset UTF-8
$koneksi->set_charset("utf8mb4");
?>