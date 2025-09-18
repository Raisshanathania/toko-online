<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>location='login.php';</script>";
    exit();
}

// Get user's orders
$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
$ambil = $koneksi->query("SELECT * FROM pembelian WHERE id_pelanggan='$id_pelanggan' ORDER BY tanggal_pembelian DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rumah Fashion</title>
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
        
        .stat-card {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .order-card {
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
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
        <h2 class="mb-4 fw-bold" style="color: #ff6b8b;">Dashboard</h2>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <a href="dashboard.php" class="active">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="riwayat.php">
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
                    <h4 class="mb-4"><i class="bi bi-person-circle me-2"></i>Selamat Datang, <?php echo $_SESSION['pelanggan']['nama_pelanggan']; ?>!</h4>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-4">
                            <div class="stat-card">
                                <i class="bi bi-wallet2"></i>
                                <h5>Rp 0</h5>
                                <p class="mb-0">Saldo Dompet</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="stat-card">
                                <i class="bi bi-heart"></i>
                                <h5>0</h5>
                                <p class="mb-0">Wishlist</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="stat-card">
                                <i class="bi bi-ticket-perforated"></i>
                                <h5>3</h5>
                                <p class="mb-0">Voucher</p>
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="mb-4"><i class="bi bi-bag-check me-2"></i>Pesanan Terbaru</h5>
                    
                    <?php if ($ambil->num_rows > 0): ?>
                        <?php while ($pecah = $ambil->fetch_assoc()): ?>
                            <div class="order-card">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">ID Pesanan: #<?php echo $pecah['id_pembelian']; ?></h6>
                                        <p class="text-muted small mb-2"><?php echo date("d F Y", strtotime($pecah['tanggal_pembelian'])); ?></p>
                                        <span class="status-badge status-<?php echo $pecah['status_pembelian']; ?>">
                                            <?php 
                                            switch($pecah['status_pembelian']) {
                                                case 'pending': echo 'Menunggu Pembayaran'; break;
                                                case 'diproses': echo 'Sedang Diproses'; break;
                                                case 'dikirim': echo 'Dikirim'; break;
                                                case 'selesai': echo 'Selesai'; break;
                                                default: echo $pecah['status_pembelian'];
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-2">Rp <?php echo number_format($pecah['total_pembelian']); ?></h5>
                                        <a href="detail_pesanan.php?id=<?php echo $pecah['id_pembelian']; ?>" class="btn btn-pink btn-sm">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-bag-x" style="font-size: 3rem; color: #ffc2cd;"></i>
                            <h5 class="mt-3">Belum Ada Pesanan</h5>
                            <p class="text-muted">Yuk, belanja produk favoritmu sekarang!</p>
                            <a href="index.php" class="btn btn-pink">
                                <i class="bi bi-bag-heart me-2"></i>Mulai Belanja
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>