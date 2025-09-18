<?php
include 'koneksi.php';

// Buat tabel wishlist jika belum ada
$query = "CREATE TABLE IF NOT EXISTS wishlist (
    id_wishlist INT(11) NOT NULL AUTO_INCREMENT,
    id_pelanggan INT(11) NOT NULL,
    id_produk INT(11) NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_wishlist),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
)";

if ($koneksi->query($query)) {
    echo "Tabel wishlist berhasil dibuat atau sudah ada.";
} else {
    echo "Error: " . $koneksi->error;
}
?>