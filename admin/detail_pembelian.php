<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}

// Get order ID
$id_pembelian = $_GET['id'];

// Get order data
$ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                          WHERE pembelian.id_pembelian='$id_pembelian'");
$detail = $ambil->fetch_assoc();

// Check if order exists
if (empty($detail)) {
    echo "<script>alert('Data pembelian tidak ditemukan');</script>";
    echo "<script>location='pembelian.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembelian - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Rumah Fashion</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pembelian.php">Pembelian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Detail Pembelian</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Pembelian</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td>Tanggal</td>
                                <td><?php echo date("d F Y", strtotime($detail['tanggal_pembelian'])); ?></td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td>Rp <?php echo number_format($detail['total_pembelian']); ?></td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td><?php echo $detail['status_pembelian']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Informasi Pelanggan</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td>Nama</td>
                                <td><?php echo $detail['nama_pelanggan']; ?></td>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <td><?php echo $detail['email_pelanggan']; ?></td>
                            </tr>
                            <tr>
                                <td>Telepon</td>
                                <td><?php echo $detail['telepon_pelanggan']; ?></td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td><?php echo $detail['alamat_pengiriman']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5>Produk yang Dibeli</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $nomor = 1;
                            $ambil_produk = $koneksi->query("SELECT * FROM pembelian_produk JOIN produk ON pembelian_produk.id_produk=produk.id_produk 
                                                            WHERE pembelian_produk.id_pembelian='$id_pembelian'");
                            while ($pecah_produk = $ambil_produk->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $nomor; ?></td>
                                <td><?php echo $pecah_produk['nama_produk']; ?></td>
                                <td>Rp <?php echo number_format($pecah_produk['harga']); ?></td>
                                <td><?php echo $pecah_produk['jumlah']; ?></td>
                                <td>Rp <?php echo number_format($pecah_produk['harga'] * $pecah_produk['jumlah']); ?></td>
                            </tr>
                            <?php $nomor++; endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="pembelian.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>