<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Silakan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Check if form is submitted
if (isset($_POST['id_produk']) && isset($_POST['jumlah'])) {
    $id_produk = (int)$_POST['id_produk'];
    $jumlah = (int)$_POST['jumlah'];
    
    // Validate the product exists
    $stmt = $koneksi->prepare("SELECT * FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Initialize cart session if not exists
        if (!isset($_SESSION['keranjang'])) {
            $_SESSION['keranjang'] = array();
        }
        
        // Add product to cart or update quantity if already exists
        if (isset($_SESSION['keranjang'][$id_produk])) {
            $_SESSION['keranjang'][$id_produk] += $jumlah;
        } else {
            $_SESSION['keranjang'][$id_produk] = $jumlah;
        }
        
        // Set success message
        $_SESSION['cart_success'] = true;
    } else {
        echo "<script>alert('Produk tidak ditemukan');</script>";
    }
}

// Redirect back to the referring page or to category page
if (isset($_SERVER['HTTP_REFERER'])) {
    echo "<script>location='" . $_SERVER['HTTP_REFERER'] . "';</script>";
} else {
    echo "<script>location='kategori.php?kategori=fashion-wanita';</script>";
}
?>