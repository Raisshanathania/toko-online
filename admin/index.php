<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}

// Get statistics
$produk = $koneksi->query("SELECT COUNT(*) as total FROM produk");
$jumlah_produk = $produk->fetch_assoc()['total'];

$pelanggan = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan");
$jumlah_pelanggan = $pelanggan->fetch_assoc()['total'];

$pembelian = $koneksi->query("SELECT COUNT(*) as total FROM pembelian");
$jumlah_pembelian = $pembelian->fetch_assoc()['total'];

$pembelian_baru = $koneksi->query("SELECT COUNT(*) as total FROM pembelian WHERE status_pembelian='pending'");
$jumlah_pembelian_baru = $pembelian_baru->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rumah Fashion</title>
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
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(to bottom, var(--soft-pink), var(--light-pink));
            color: white;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
        }
        
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: all 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }
        
        .main-content {
            margin-left: 250px;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: none;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .recent-orders {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        .table th {
            border-top: none;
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
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-4 text-center border-bottom">
                    <h4 class="mb-0">Rumah Fashion</h4>
                    <p class="mb-0 small">Admin Panel</p>
                </div>
                
                <a href="index.php" class="active">
                    <i class="bi bi-speedometer2 me-3"></i>Dashboard
                </a>
                <a href="produk.php">
                    <i class="bi bi-bag me-3"></i>Produk
                </a>
                <a href="pelanggan.php">
                    <i class="bi bi-people me-3"></i>Pelanggan
                </a>
                <a href="pembelian.php">
                    <i class="bi bi-cart-check me-3"></i>Pembelian
                </a>
                <a href="laporan.php">
                    <i class="bi bi-file-earmark-bar-graph me-3"></i>Laporan
                </a>
                <a href="logout.php">
                    <i class="bi bi-box-arrow-left me-3"></i>Logout
                </a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light py-3">
                    <div class="container-fluid">
                        <h4 class="mb-0">Dashboard</h4>
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-4"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="fitur_baru.php"><i class="bi bi-lightbulb me-2"></i>Panduan Fitur Baru</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                
                <div class="container-fluid p-4">
                    <div class="row mb-4">
                        <div class="col-md-3 mb-4">
                            <a href="produk.php" class="text-decoration-none">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h5 class="card-title">Produk</h5>
                                                <h2 class="mb-0"><?php echo $jumlah_produk; ?></h2>
                                            </div>
                                            <div class="stat-icon bg-primary text-white">
                                                <i class="bi bi-bag"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <a href="pelanggan.php" class="text-decoration-none">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h5 class="card-title">Pelanggan</h5>
                                                <h2 class="mb-0"><?php echo $jumlah_pelanggan; ?></h2>
                                            </div>
                                            <div class="stat-icon bg-success text-white">
                                                <i class="bi bi-people"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <a href="pembelian.php" class="text-decoration-none">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h5 class="card-title">Pembelian</h5>
                                                <h2 class="mb-0"><?php echo $jumlah_pembelian; ?></h2>
                                            </div>
                                            <div class="stat-icon bg-info text-white">
                                                <i class="bi bi-cart-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <a href="pembelian.php?status=pending" class="text-decoration-none">
                                <div class="card stat-card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h5 class="card-title">Pesanan Baru</h5>
                                                <h2 class="mb-0"><?php echo $jumlah_pembelian_baru; ?></h2>
                                            </div>
                                            <div class="stat-icon bg-warning text-white">
                                                <i class="bi bi-bell"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="recent-orders p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="mb-0">Pesanan Terbaru</h5>
                                    <a href="pembelian.php" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Pelanggan</th>
                                                <th>Tanggal</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $ambil = $koneksi->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan ORDER BY pembelian.tanggal_pembelian DESC LIMIT 5");
                                            while ($pecah = $ambil->fetch_assoc()):
                                            ?>
                                            <tr>
                                                <td>#<?php echo $pecah['id_pembelian']; ?></td>
                                                <td><?php echo $pecah['nama_pelanggan']; ?></td>
                                                <td><?php echo date("d/m/Y", strtotime($pecah['tanggal_pembelian'])); ?></td>
                                                <td>Rp <?php echo number_format($pecah['total_pembelian']); ?></td>
                                                <td>
                                                    <span class="status-badge status-<?php echo $pecah['status_pembelian']; ?>">
                                                        <?php 
                                                        switch($pecah['status_pembelian']) {
                                                            case 'pending': echo 'Pending'; break;
                                                            case 'diproses': echo 'Diproses'; break;
                                                            case 'dikirim': echo 'Dikirim'; break;
                                                            case 'selesai': echo 'Selesai'; break;
                                                            default: echo $pecah['status_pembelian'];
                                                        }
                                                        ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="detail_pembelian.php?id=<?php echo $pecah['id_pembelian']; ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>