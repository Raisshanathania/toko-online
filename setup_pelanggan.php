<?php
include 'koneksi.php';

// Hapus semua data pelanggan yang ada
$koneksi->query("DELETE FROM pelanggan");

// Tambahkan sample pelanggan dengan password yang sudah di-hash dengan benar
$password = 'password123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO pelanggan (email_pelanggan, password_pelanggan, nama_pelanggan, telepon_pelanggan, alamat_pelanggan) 
         VALUES ('pelanggan@gmail.com', '$hashedPassword', 'Pelanggan Rumah Fashion', '08123456789', 'Jl. Merdeka No. 123, Jakarta')";

if ($koneksi->query($query)) {
    echo "<div class='container mt-5'>";
    echo "<div class='alert alert-success text-center'>";
    echo "<h4 class='alert-heading'>Sample Pelanggan Berhasil Ditambahkan!</h4>";
    echo "<p>Anda bisa login dengan kredensial berikut:</p>";
    echo "<p><strong>Email:</strong> pelanggan@gmail.com</p>";
    echo "<p><strong>Password:</strong> password123</p>";
    echo "<a href='login.php' class='btn btn-primary'>Login Sekarang</a>";
    echo "</div>";
    echo "</div>";
} else {
    echo "<div class='container mt-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4>Gagal menambahkan sample pelanggan: " . $koneksi->error . "</h4>";
    echo "</div>";
    echo "</div>";
}
?>