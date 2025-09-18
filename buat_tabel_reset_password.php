<?php
include 'koneksi.php';

// Buat tabel reset_password jika belum ada
$query = "CREATE TABLE IF NOT EXISTS reset_password (
    id INT(11) NOT NULL AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(100) NOT NULL,
    expiry DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY token (token)
)";

if ($koneksi->query($query)) {
    echo "Tabel reset_password berhasil dibuat atau sudah ada.";
} else {
    echo "Error: " . $koneksi->error;
}
?>