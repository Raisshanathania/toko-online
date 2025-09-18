<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>location='login.php';</script>";
    exit();
}

// Get user ID
$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

// Handle add to wishlist
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah' && isset($_GET['id'])) {
    $id_produk = $_GET['id'];
    
    // Check if product already in wishlist
    $check = $koneksi->query("SELECT * FROM wishlist WHERE id_pelanggan='$id_pelanggan' AND id_produk='$id_produk'");
    
    if ($check->num_rows == 0) {
        // Add to wishlist
        $koneksi->query("INSERT INTO wishlist (id_pelanggan, id_produk) VALUES ('$id_pelanggan', '$id_produk')");
    }
    
    echo "<script>location='wishlist.php';</script>";
    exit();
}

// Handle remove from wishlist
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus' && isset($_GET['id'])) {
    $id_produk = $_GET['id'];
    
    // Remove from wishlist
    $koneksi->query("DELETE FROM wishlist WHERE id_pelanggan='$id_pelanggan' AND id_produk='$id_produk'");
    
    echo "<script>location='wishlist.php';</script>";
    exit();
}

// Get wishlist items
$ambil = $koneksi->query("SELECT * FROM wishlist JOIN produk ON wishlist.id_produk=produk.id_produk 
                          WHERE wishlist.id_pelanggan='$id_pelanggan' ORDER BY wishlist.tanggal_ditambahkan DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist - Rumah Fashion</title>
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
        
        .product-card {
            border: 1px solid var(--very-light-pink);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .product-img {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid var(--very-light-pink);
        }
        
        .product-price {
            color: #ff6b8b;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .btn-pink {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            border: none;
            color: white;
            border-radius: 30px;
            padding: 8px 20px;
        }
        
        .btn-pink:hover {
            background: linear-gradient(to right, var(--dark-pink), var(--soft-pink));
            color: white;
        }
        
        .btn-outline-pink {
            border: 2px solid var(--soft-pink);
            color: var(--soft-pink);
            border-radius: 30px;
            padding: 8px 20px;
        }
        
        .btn-outline-pink:hover {
            background: var(--soft-pink);
            color: white;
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
        <h2 class="mb-4 fw-bold" style="color: #ff6b8b;">Wishlist</h2>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <a href="dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="riwayat.php">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Pesanan
                    </a>
                    <a href="profil.php">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                    <a href="wishlist.php" class="active">
                        <i class="bi bi-heart me-2"></i>Wishlist
                    </a>
                    <a href="logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="content-card">
                    <h4 class="mb-4"><i class="bi bi-heart me-2"></i>Daftar Keinginan</h4>
                    
                    <?php if ($ambil->num_rows > 0): ?>
                        <div class="row">
                            <?php while ($pecah = $ambil->fetch_assoc()): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="product-card h-100">
                                        <img src="assets/img/<?php echo $pecah['foto_produk']; ?>" class="product-img w-100" alt="<?php echo $pecah['nama_produk']; ?>">
                                        <div class="p-3">
                                            <h6><?php echo $pecah['nama_produk']; ?></h6>
                                            <p class="text-muted small"><?php echo substr($pecah['deskripsi_produk'], 0, 50); ?>...</p>
                                            <div class="d-flex justify-content-between align-items-center mt-2">
                                                <span class="product-price">Rp <?php echo number_format($pecah['harga_produk']); ?></span>
                                            </div>
                                            <div class="d-flex gap-2 mt-3">
                                                <a href="beli.php?id=<?php echo $pecah['id_produk']; ?>" class="btn btn-pink btn-sm flex-grow-1">
                                                    <i class="bi bi-cart-plus"></i> Beli
                                                </a>
                                                <a href="wishlist.php?aksi=hapus&id=<?php echo $pecah['id_produk']; ?>" class="btn btn-outline-pink btn-sm" 
                                                   onclick="return confirm('Yakin ingin menghapus dari wishlist?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-heart" style="font-size: 5rem; color: #ffc2cd;"></i>
                            <h4 class="mt-3">Wishlist Kosong</h4>
                            <p class="text-muted mb-4">Yuk, tambahkan produk favoritmu ke wishlist!</p>
                            <a href="index.php" class="btn btn-pink">
                                <i class="bi bi-bag-heart me-2"></i>Lihat Produk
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