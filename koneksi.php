<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "toko_online";

try {
    $koneksi = new mysqli($host, $user, $pass, $dbname);
    
    // Cek koneksi
    if ($koneksi->connect_error) {
        die("Koneksi gagal: " . $koneksi->connect_error);
    }
} catch (mysqli_sql_exception $e) {
    die("Database 'toko_online' tidak ditemukan. Silakan buat database terlebih dahulu.");
}
?>
