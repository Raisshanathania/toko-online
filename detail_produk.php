<?php
session_start();
include 'koneksi.php';

// Get product ID from URL
$id_produk = isset($_GET['id']) ? $_GET['id'] : 0;

// Get product details
$ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
$produk = $ambil->fetch_assoc();

// Check if product exists
if (empty($produk)) {
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $produk['nama_produk']; ?> - Rumah Fashion</title>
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
        
        .product-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .product-img-main {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
        }
        
        .product-img-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .product-img-thumb.active {
            border-color: var(--soft-pink);
        }
        
        .product-price {
            color: #ff6b8b;
            font-weight: 700;
            font-size: 1.8rem;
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
        
        .btn-outline-pink {
            border: 2px solid var(--soft-pink);
            color: var(--soft-pink);
            border-radius: 30px;
            padding: 12px 25px;
            font-weight: 600;
        }
        
        .btn-outline-pink:hover {
            background: var(--soft-pink);
            color: white;
        }
        
        .quantity-control {
            width: 150px;
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        
        .quantity-btn {
            background: var(--soft-pink);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
        }
        
        .quantity-input {
            border: none;
            text-align: center;
            width: 70px;
            font-size: 1.2rem;
        }
        
        .tab-content {
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 25px;
            margin-top: 20px;
        }
        
        .nav-tabs .nav-link {
            color: #666;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--dark-pink);
            border-bottom: 3px solid var(--soft-pink);
            background: transparent;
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
                    <div class="search-bar d-flex">
                        <input type="text" class="form-control" placeholder="Cari produk, toko, dll...">
                        <button class="btn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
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
                <li class="breadcrumb-item active" aria-current="page"><?php echo $produk['nama_produk']; ?></li>
            </ol>
        </nav>
        
        <div class="product-container p-4 mb-4">
            <div class="row">
                <div class="col-md-6">
                    <img src="assets/img/<?php echo $produk['foto_produk']; ?>" class="product-img-main mb-3" alt="<?php echo $produk['nama_produk']; ?>">
                    
                    <div class="d-flex gap-3">
                        <img src="assets/img/<?php echo $produk['foto_produk']; ?>" class="product-img-thumb active" alt="<?php echo $produk['nama_produk']; ?>" onclick="changeImage(this)">
                        <img src="assets/img/<?php echo $produk['foto_produk']; ?>" class="product-img-thumb" alt="<?php echo $produk['nama_produk']; ?>" onclick="changeImage(this)">
                        <img src="assets/img/<?php echo $produk['foto_produk']; ?>" class="product-img-thumb" alt="<?php echo $produk['nama_produk']; ?>" onclick="changeImage(this)">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h2 class="fw-bold mb-3"><?php echo $produk['nama_produk']; ?></h2>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <span class="badge bg-warning">4.8 ★</span>
                        </div>
                        <div>
                            <span class="text-muted">Terjual 1.2RB+</span>
                        </div>
                    </div>
                    
                    <div class="product-price mb-4">Rp <?php echo number_format($produk['harga_produk']); ?></div>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Deskripsi</h6>
                        <p><?php echo $produk['deskripsi_produk']; ?></p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Berat</h6>
                        <p><?php echo $produk['berat_produk']; ?> gram</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Jumlah</h6>
                        <div class="quantity-control d-flex align-items-center">
                            <button class="quantity-btn" type="button" onclick="updateQuantity(-1)">-</button>
                            <input type="number" min="1" id="quantity" value="1" class="quantity-input">
                            <button class="quantity-btn" type="button" onclick="updateQuantity(1)">+</button>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <a href="beli.php?id=<?php echo $produk['id_produk']; ?>" class="btn btn-pink flex-grow-1">
                            <i class="bi bi-cart-plus me-2"></i>Beli Sekarang
                        </a>
                        <?php if (isset($_SESSION['pelanggan'])): ?>
                            <a href="wishlist.php?aksi=tambah&id=<?php echo $produk['id_produk']; ?>" class="btn btn-outline-pink">
                                <i class="bi bi-heart"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="product-container p-4">
            <ul class="nav nav-tabs" id="productTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab">Deskripsi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button" role="tab">Ulasan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Info Produk</button>
                </li>
            </ul>
            
            <div class="tab-content" id="productTabContent">
                <div class="tab-pane fade show active" id="desc" role="tabpanel">
                    <h5>Deskripsi Produk</h5>
                    <p><?php echo $produk['deskripsi_produk']; ?></p>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>
                
                <div class="tab-pane fade" id="review" role="tabpanel">
                    <h5>Ulasan Produk</h5>
                    <div class="d-flex mb-4">
                        <div class="me-4 text-center">
                            <h1 class="fw-bold" style="color: #ff6b8b;">4.8</h1>
                            <p class="text-muted mb-0">dari 5</p>
                            <span class="badge bg-warning">★★★★★</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2">5 ★</span>
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 80%"></div>
                                </div>
                                <span class="ms-2 text-muted">80%</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <span class="me-2">4 ★</span>
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 15%"></div>
                                </div>
                                <span class="ms-2 text-muted">15%</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="me-2">3 ★</span>
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 5%"></div>
                                </div>
                                <span class="ms-2 text-muted">5%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-bottom pb-4 mb-4">
                        <div class="d-flex mb-3">
                            <div class="me-3">
                                <div class="rounded-circle bg-secondary" style="width: 50px; height: 50px;"></div>
                            </div>
                            <div>
                                <h6 class="mb-1">Andi Prasetyo</h6>
                                <p class="text-muted small mb-1">2 hari yang lalu</p>
                                <span class="badge bg-warning">★★★★★</span>
                                <p class="mt-2">Produknya bagus sekali! Kualitas sesuai dengan harga. Pengiriman cepat dan packaging rapi. Recommended banget!</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-bottom pb-4 mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <div class="rounded-circle bg-secondary" style="width: 50px; height: 50px;"></div>
                            </div>
                            <div>
                                <h6 class="mb-1">Siti Nurhaliza</h6>
                                <p class="text-muted small mb-1">1 minggu yang lalu</p>
                                <span class="badge bg-warning">★★★★★</span>
                                <p class="mt-2">Sangat memuaskan! Produk sesuai ekspektasi. Seller ramah dan responsif. Pasti belanja lagi di sini.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="info" role="tabpanel">
                    <h5>Informasi Produk</h5>
                    <table class="table">
                        <tr>
                            <td><strong>Nama Produk</strong></td>
                            <td><?php echo $produk['nama_produk']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Berat</strong></td>
                            <td><?php echo $produk['berat_produk']; ?> gram</td>
                        </tr>
                        <tr>
                            <td><strong>Kondisi</strong></td>
                            <td>Baru</td>
                        </tr>
                        <tr>
                            <td><strong>Asal Barang</strong></td>
                            <td>Jakarta, Indonesia</td>
                        </tr>
                        <tr>
                            <td><strong>SKU</strong></td>
                            <td>TKP-<?php echo $produk['id_produk']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeImage(element) {
            document.querySelectorAll('.product-img-thumb').forEach(img => {
                img.classList.remove('active');
            });
            element.classList.add('active');
            document.querySelector('.product-img-main').src = element.src;
        }
        
        function updateQuantity(change) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value);
            value += change;
            
            if (value < 1) value = 1;
            input.value = value;
        }
    </script>
</body>
</html>