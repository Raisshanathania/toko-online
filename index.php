<?php
session_start();
include 'koneksi.php';

// Fetch all products
$ambil = $koneksi->query("SELECT * FROM produk");

// Handle discount code if provided
if (isset($_GET['use_discount']) && !empty($_GET['use_discount'])) {
    $_SESSION['discount_code'] = $_GET['use_discount'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online - Pink Soft Theme</title>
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
            background-color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-bar {
            background-color: white;
            border-radius: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .search-bar input {
            border: none;
            outline: none;
            border-radius: 30px 0 0 30px;
        }
        
        .search-bar button {
            border: none;
            border-radius: 0 30px 30px 0;
            background-color: var(--dark-pink);
            color: white;
        }
        
        .category-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border: 1px solid var(--very-light-pink);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        
        .category-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(to bottom right, var(--soft-pink), var(--light-pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
        }
        
        .product-card {
            border: 1px solid var(--very-light-pink);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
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
        
        .flash-sale-badge {
            background: linear-gradient(to right, #ff4757, #ff6b6b);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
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
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 25px;
            color: #ff6b8b;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            border-radius: 3px;
        }
        
        .banner {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .footer {
            background: linear-gradient(to right, #fff0f5, #ffe6f0);
            padding: 40px 0;
            margin-top: 50px;
        }
        
        .footer a {
            color: #ff6b8b;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: #ff4757;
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
                <div class="mx-auto w-50">
                    <form method="get" action="cari.php">
                        <div class="search-bar d-flex">
                            <input type="text" class="form-control" name="q" placeholder="Cari produk, toko, dll...">
                            <button class="btn" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                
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
                    <?php if (isset($_SESSION['pelanggan'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i><?php echo $_SESSION['pelanggan']['nama_pelanggan']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="riwayat.php">Riwayat Belanja</a></li>
                                <li><a class="dropdown-item" href="wishlist.php">Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="login.php">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="admin_login.php">
                                <i class="bi bi-shield-lock me-1"></i>Login Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['discount_code'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-tag-fill me-2"></i>Kode diskon <strong><?php echo $_SESSION['discount_code']; ?></strong> akan diterapkan saat checkout.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Banner -->
        <div class="banner text-center">
            <h2 class="fw-bold">FLASH SALE HARI INI!</h2>
            <p class="mb-3">Diskon hingga 70% untuk semua produk</p>
            <a href="claim_discount.php" class="btn btn-light btn-lg">
                <i class="bi bi-lightning-fill me-2"></i>Lihat Sekarang
            </a>
        </div>
        
        <!-- Categories -->
        <h3 class="section-title">Kategori Populer</h3>
        <div class="row mb-5">
            <div class="col-3 mb-4">
                <a href="kategori.php?kategori=fashion-wanita" class="text-decoration-none">
                    <div class="category-card text-center p-4">
                        <div class="category-icon">
                            <i class="bi bi-t-shirt"></i>
                        </div>
                        <h6>Fashion Wanita</h6>
                    </div>
                </a>
            </div>
            <div class="col-3 mb-4">
                <a href="kategori.php?kategori=aksesoris" class="text-decoration-none">
                    <div class="category-card text-center p-4">
                        <div class="category-icon">
                            <i class="bi bi-watch"></i>
                        </div>
                        <h6>Aksesoris</h6>
                    </div>
                </a>
            </div>
            <div class="col-3 mb-4">
                <a href="kategori.php?kategori=kecantikan" class="text-decoration-none">
                    <div class="category-card text-center p-4">
                        <div class="category-icon">
                            <i class="bi bi-heart"></i>
                        </div>
                        <h6>Kecantikan</h6>
                    </div>
                </a>
            </div>
            <div class="col-3 mb-4">
                <!-- Placeholder for future category -->
                <div class="category-card text-center p-4">
                    <div class="category-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <h6>Lainnya</h6>
                </div>
            </div>
        </div>
        
        <!-- Flash Sale Products -->
        <h3 class="section-title">Flash Sale</h3>
        <div class="row mb-5">
            <?php 
            $ambil_flash = $koneksi->query("SELECT * FROM produk LIMIT 4");
            while ($perproduk = $ambil_flash->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="assets/img/<?php echo $perproduk['foto_produk']; ?>" class="product-img w-100" alt="<?php echo $perproduk['nama_produk']; ?>">
                            <span class="flash-sale-badge position-absolute top-0 start-0 m-2">FLASH SALE</span>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold"><?php echo $perproduk['nama_produk']; ?></h6>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="product-price">Rp <?php echo number_format($perproduk['harga_produk']); ?></span>
                                <button class="btn btn-pink btn-sm">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- All Products -->
        <h3 class="section-title">Produk Terbaru</h3>
        <div class="row">
            <?php 
            $ambil_produk = $koneksi->query("SELECT * FROM produk");
            while ($perproduk = $ambil_produk->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="product-card h-100">
                        <img src="assets/img/<?php echo $perproduk['foto_produk']; ?>" class="product-img w-100" alt="<?php echo $perproduk['nama_produk']; ?>">
                        <div class="p-3">
                            <h6><?php echo $perproduk['nama_produk']; ?></h6>
                            <p class="text-muted small"><?php echo substr($perproduk['deskripsi_produk'], 0, 50); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="product-price">Rp <?php echo number_format($perproduk['harga_produk']); ?></span>
                                <a href="beli.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-pink btn-sm">
                                    <i class="bi bi-cart-plus"></i> Beli
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="text-dark">Toko Pink</h5>
                    <p class="text-muted">Toko online terpercaya dengan produk berkualitas dan harga terjangkau.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-dark">Layanan Pelanggan</h6>
                    <ul class="list-unstyled">
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Cara Pembelian</a></li>
                        <li><a href="#">Pengiriman</a></li>
                        <li><a href="#">Pengembalian</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-dark">Tentang Kami</h6>
                    <ul class="list-unstyled">
                        <li><a href="#">Tentang Toko Pink</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="text-dark">Ikuti Kami</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-dark"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-dark"><i class="bi bi-tiktok fs-4"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center text-muted">
                <p>&copy; 2025 Toko Pink. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>