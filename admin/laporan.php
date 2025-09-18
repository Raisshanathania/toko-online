<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}

// Get filter dates
$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : date('Y-m-01');
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : date('Y-m-t');

// Get sales data
$ambil = $koneksi->query("SELECT *, pembelian.id_pembelian as id_pembelian, 
                          pembelian.total_pembelian as total_pembelian,
                          pembelian.tanggal_pembelian as tanggal_pembelian,
                          pembelian.status_pembelian as status_pembelian
                          FROM pembelian 
                          JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan
                          WHERE pembelian.tanggal_pembelian BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
                          ORDER BY pembelian.tanggal_pembelian DESC");

// Calculate total sales
$total_penjualan = 0;
while ($row = $ambil->fetch_assoc()) {
    $total_penjualan += $row['total_pembelian'];
}

// Reset pointer
$ambil = $koneksi->query("SELECT *, pembelian.id_pembelian as id_pembelian, 
                          pembelian.total_pembelian as total_pembelian,
                          pembelian.tanggal_pembelian as tanggal_pembelian,
                          pembelian.status_pembelian as status_pembelian
                          FROM pembelian 
                          JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan
                          WHERE pembelian.tanggal_pembelian BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
                          ORDER BY pembelian.tanggal_pembelian DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Admin Rumah Fashion</title>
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
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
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
                
                <a href="index.php">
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
                <a href="laporan.php" class="active">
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
                        <h4 class="mb-0">Laporan Penjualan</h4>
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-4"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
                
                <div class="container-fluid p-4">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="card-title">Total Penjualan</h5>
                                            <h2 class="mb-0">Rp <?php echo number_format($total_penjualan); ?></h2>
                                            <p class="mb-0 text-muted">
                                                Periode: <?php echo date("d F Y", strtotime($tanggal_awal)); ?> - <?php echo date("d F Y", strtotime($tanggal_akhir)); ?>
                                            </p>
                                        </div>
                                        <div class="stat-icon bg-success text-white">
                                            <i class="bi bi-currency-dollar"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Filter Laporan</h5>
                                </div>
                                <div class="card-body">
                                    <form method="get" class="row g-3">
                                        <div class="col-md-5">
                                            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
                                            <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?php echo $tanggal_awal; ?>">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                                            <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?php echo $tanggal_akhir; ?>">
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="recent-orders p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="mb-0">Data Penjualan</h5>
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($pecah = $ambil->fetch_assoc()): ?>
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
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <?php if ($ambil->num_rows == 0): ?>
                                    <div class="text-center py-5">
                                        <i class="bi bi-file-earmark-bar-graph" style="font-size: 3rem; color: #dee2e6;"></i>
                                        <h5 class="mt-3">Tidak ada data penjualan</h5>
                                        <p class="text-muted">Silakan sesuaikan filter tanggal untuk melihat data penjualan.</p>
                                    </div>
                                <?php endif; ?>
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