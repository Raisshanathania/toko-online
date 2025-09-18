<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>location='login.php';</script>";
    exit();
}

// Get order ID from URL
$id_pembelian = isset($_GET['id']) ? $_GET['id'] : 0;

// Get order details
$ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan 
                          WHERE pembelian.id_pembelian='$id_pembelian' AND pembelian.id_pelanggan='".$_SESSION['pelanggan']['id_pelanggan']."'");

$detail = $ambil->fetch_assoc();

// Check if order exists
if (empty($detail)) {
    echo "<script>location='riwayat.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo $detail['id_pembelian']; ?> - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --soft-pink: #ffc2cd;
            --light-pink: #ffdae3;
            --dark-pink: #ff8fab;
            --very-light-pink: #fff0f5;
            --accent-pink: #ffafcc;
        }
        
        body {
            background-color: var(--very-light-pink);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 25px 0;
            height: fit-content;
        }
        
        .sidebar a {
            color: #666;
            text-decoration: none;
            padding: 12px 25px;
            display: block;
            border-radius: 10px;
            margin: 5px 15px;
            transition: all 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            color: white;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .product-price {
            color: #ff6b8b;
            font-weight: 700;
        }
        
        .btn-pink {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            border: none;
            color: white;
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 600;
        }
        
        .btn-pink:hover {
            background: linear-gradient(to right, var(--dark-pink), var(--soft-pink));
            color: white;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-diproses {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-dikirim {
            background: #d4edda;
            color: #155724;
        }
        
        .status-selesai {
            background: #d1ecf1;
            color: #0c5460;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="index.php">
                <i class="bi bi-bag-heart me-2"></i>RUMAH FASHION
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="keranjang.php">
                            <i class="bi bi-cart3 me-1"></i>Keranjang
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['pelanggan']['nama_pelanggan']; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="riwayat.php">Riwayat Belanja</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="riwayat.php">Riwayat Belanja</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Pesanan #<?php echo $detail['id_pembelian']; ?></li>
            </ol>
        </nav>
        
        <h2 class="mb-4 fw-bold" style="color: #ff6b8b;">Detail Pesanan #<?php echo $detail['id_pembelian']; ?></h2>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <a href="dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="riwayat.php" class="active">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Pesanan
                    </a>
                    <a href="profil.php">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                    <a href="wishlist.php">
                        <i class="bi bi-heart me-2"></i>Wishlist
                    </a>
                    <a href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="content-card">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-4"><i class="bi bi-receipt me-2"></i>Informasi Pesanan</h5>
                            
                            <table class="table">
                                <tr>
                                    <td><strong>ID Pesanan</strong></td>
                                    <td>#<?php echo $detail['id_pembelian']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal</strong></td>
                                    <td><?php echo date("d F Y", strtotime($detail['tanggal_pembelian'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $detail['status_pembelian']; ?>">
                                            <?php 
                                            switch($detail['status_pembelian']) {
                                                case 'pending': echo 'Menunggu Pembayaran'; break;
                                                case 'diproses': echo 'Sedang Diproses'; break;
                                                case 'dikirim': echo 'Dikirim'; break;
                                                case 'selesai': echo 'Selesai'; break;
                                                default: echo $detail['status_pembelian'];
                                            }
                                            ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Total Pembayaran</strong></td>
                                    <td class="product-price">Rp <?php echo number_format($detail['total_pembelian']); ?></td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="mb-4"><i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman</h5>
                            
                            <table class="table">
                                <tr>
                                    <td><strong>Nama Penerima</strong></td>
                                    <td><?php echo $detail['nama_pelanggan']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon</strong></td>
                                    <td><?php echo $detail['telepon_pelanggan']; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td><?php echo $detail['alamat_pengiriman']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-4"><i class="bi bi-bag me-2"></i>Produk yang Dipesan</h5>
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambil_produk = $koneksi->query("SELECT * FROM pembelian_produk JOIN produk ON pembelian_produk.id_produk=produk.id_produk 
                                                                WHERE pembelian_produk.id_pembelian='".$detail['id_pembelian']."'");
                                while ($pecah_produk = $ambil_produk->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex">
                                            <img src="assets/img/<?php echo $pecah_produk['foto_produk']; ?>" class="product-img me-3" alt="<?php echo $pecah_produk['nama_produk']; ?>">
                                            <div>
                                                <h6 class="mb-0"><?php echo $pecah_produk['nama_produk']; ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp <?php echo number_format($pecah_produk['harga']); ?></td>
                                    <td><?php echo $pecah_produk['jumlah']; ?></td>
                                    <td class="product-price">Rp <?php echo number_format($pecah_produk['harga'] * $pecah_produk['jumlah']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <a href="riwayat.php" class="btn btn-pink">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>