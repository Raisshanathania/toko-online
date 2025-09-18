<?php
session_start();
include 'koneksi.php';

// Get search query from URL
$query = isset($_GET['q']) ? $_GET['q'] : '';

// Search products
if (!empty($query)) {
    $ambil = $koneksi->query("SELECT * FROM produk WHERE nama_produk LIKE '%$query%' OR deskripsi_produk LIKE '%$query%'");
} else {
    $ambil = $koneksi->query("SELECT * FROM produk");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo !empty($query) ? 'Hasil Pencarian: ' . $query : 'Semua Produk'; ?> - Rumah Fashion</title>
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
        
        .filter-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 25px;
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
                    <form method="get">
                        <div class="search-bar d-flex">
                            <input type="text" class="form-control" name="q" placeholder="Cari produk, toko, dll..." value="<?php echo htmlspecialchars($query); ?>">
                            <button class="btn">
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
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo !empty($query) ? 'Hasil Pencarian: ' . $query : 'Semua Produk'; ?>
                </li>
            </ol>
        </nav>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="filter-card">
                    <h5 class="mb-4">Filter</h5>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Kategori</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="kategori1">
                            <label class="form-check-label" for="kategori1">Fashion Wanita</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="kategori2">
                            <label class="form-check-label" for="kategori2">Aksesoris</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="kategori3">
                            <label class="form-check-label" for="kategori3">Elektronik</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="kategori4">
                            <label class="form-check-label" for="kategori4">Kecantikan</label>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Harga</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="harga1">
                            <label class="form-check-label" for="harga1">Dibawah Rp 100.000</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="harga2">
                            <label class="form-check-label" for="harga2">Rp 100.000 - Rp 300.000</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="harga3">
                            <label class="form-check-label" for="harga3">Rp 300.000 - Rp 500.000</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="harga4">
                            <label class="form-check-label" for="harga4">Diatas Rp 500.000</label>
                        </div>
                    </div>
                    
                    <button class="btn btn-pink w-100">Terapkan Filter</button>
                </div>
            </div>
            
            <div class="col-lg-9">
                <h3 class="section-title">
                    <?php echo !empty($query) ? 'Hasil Pencarian: ' . $query : 'Semua Produk'; ?>
                    <span class="text-muted fs-6">(<?php echo $ambil->num_rows; ?> produk)</span>
                </h3>
                
                <?php if ($ambil->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($perproduk = $ambil->fetch_assoc()): ?>
                            <div class="col-md-4 mb-4">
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
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-search" style="font-size: 5rem; color: #ffc2cd;"></i>
                        <h4 class="mt-3">Produk Tidak Ditemukan</h4>
                        <p class="text-muted mb-4">Coba kata kunci lain atau lihat produk lainnya</p>
                        <a href="index.php" class="btn btn-pink">
                            <i class="bi bi-bag-heart me-2"></i>Lihat Semua Produk
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>