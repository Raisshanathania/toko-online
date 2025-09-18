<?php
session_start();

// Get product ID from URL
$id_produk = $_GET['id'];

// Remove item from cart
unset($_SESSION['keranjang'][$id_produk]);

echo "<script>alert('Produk telah dihapus dari keranjang');</script>";
echo "<script>location='keranjang.php';</script>";
?>