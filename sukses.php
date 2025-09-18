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
$ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pembelian='$id_pembelian' AND id_pelanggan='".$_SESSION['pelanggan']['id_pelanggan']."'");
$detail = $ambil->fetch_assoc();

// Check if order exists
if (empty($detail)) {
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Rumah Fashion</title>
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
        
        .success-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            max-width: 800px;
            margin: 50px auto;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 3rem;
        }
        
        .btn-pink {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            border: none;
            color: white;
            border-radius: 30px;
            padding: 12px 25px;
            font-weight: 600;
        }
        
        .btn-pink:hover {
            background: linear-gradient(to right, var(--dark-pink), var(--soft-pink));
            color: white;
        }
        
        .order-card {
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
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

    <div class="container">
        <div class="success-container">
            <div class="p-5 text-center">
                <div class="success-icon">
                    <i class="bi bi-check"></i>
                </div>
                <h2 class="fw-bold mb-3" style="color: #ff6b8b;">Pesanan Berhasil!</h2>
                <p class="text-muted mb-4">Terima kasih atas pesanan Anda. Pesanan Anda sedang diproses dan akan segera dikirim.</p>
                
                <div class="order-card text-start">
                    <h5 class="mb-4"><i class="bi bi-receipt me-2"></i>Detail Pesanan</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>ID Pesanan:</strong> #<?php echo $detail['id_pembelian']; ?></p>
                            <p class="mb-1"><strong>Tanggal:</strong> <?php echo date("d F Y", strtotime($detail['tanggal_pembelian'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Total Pembayaran:</strong> <span class="product-price">Rp <?php echo number_format($detail['total_pembelian']); ?></span></p>
                            <?php if ($detail['diskon'] > 0): ?>
                                <p class="mb-1"><strong>Diskon (<?php echo $detail['kode_diskon']; ?>):</strong> <span class="text-success">-Rp <?php echo number_format($detail['diskon']); ?></span></p>
                            <?php endif; ?>
                            <p class="mb-1"><strong>Status:</strong> <span class="badge bg-warning">Menunggu Pembayaran</span></p>
                        </div>
                    </div>
                    
                    <h6 class="mt-4 mb-3">Produk yang Dipesan:</h6>
                    <?php 
                    $ambil_produk = $koneksi->query("SELECT * FROM pembelian_produk JOIN produk ON pembelian_produk.id_produk=produk.id_produk 
                                                    WHERE pembelian_produk.id_pembelian='".$detail['id_pembelian']."'");
                    while ($pecah_produk = $ambil_produk->fetch_assoc()):
                    ?>
                        <div class="d-flex mb-3">
                            <img src="assets/img/<?php echo $pecah_produk['foto_produk']; ?>" class="product-img me-3" alt="<?php echo $pecah_produk['nama_produk']; ?>">
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?php echo $pecah_produk['nama_produk']; ?></h6>
                                <p class="text-muted small mb-2"><?php echo $pecah_produk['jumlah']; ?> x Rp <?php echo number_format($pecah_produk['harga']); ?></p>
                                <p class="mb-0 product-price">Rp <?php echo number_format($pecah_produk['harga'] * $pecah_produk['jumlah']); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-pink me-3">
                        <i class="bi bi-bag-heart me-2"></i>Lanjutkan Belanja
                    </a>
                    <a href="riwayat.php" class="btn btn-outline-pink">
                        <i class="bi bi-clock-history me-2"></i>Lihat Riwayat Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>