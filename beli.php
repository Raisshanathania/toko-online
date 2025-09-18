<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Silakan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Get product ID from URL
$id_produk = $_GET['id'];

// Get product data
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
$pecah = $ambil->fetch_assoc();

// Add to cart (using session for simplicity)
// In a real application, you would save this to database
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array();
}

// Check if product already in cart
if (isset($_SESSION['keranjang'][$id_produk])) {
    $_SESSION['keranjang'][$id_produk] += 1;
} else {
    $_SESSION['keranjang'][$id_produk] = 1;
}

echo "<script>alert('Produk telah masuk ke keranjang belanja');</script>";
echo "<script>location='keranjang.php';</script>";
?>