<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Silakan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Update cart if form is submitted
if (isset($_POST['update'])) {
    foreach ($_POST['jumlah'] as $id_produk => $jumlah) {
        if ($jumlah > 0) {
            $_SESSION['keranjang'][$id_produk] = $jumlah;
        } else {
            unset($_SESSION['keranjang'][$id_produk]);
        }
    }
    echo "<script>alert('Keranjang telah diperbarui');</script>";
    echo "<script>location='keranjang.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Rumah Fashion</title>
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
        
        .cart-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .product-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .product-price {
            color: #ff6b8b;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .quantity-control {
            width: 120px;
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        
        .quantity-btn {
            background: var(--soft-pink);
            border: none;
            color: white;
            width: 35px;
            height: 35px;
        }
        
        .quantity-input {
            border: none;
            text-align: center;
            width: 50px;
        }
        
        .summary-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            padding: 25px;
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
        
        .voucher-card {
            background: linear-gradient(to right, #fff0f5, #ffe6f0);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .voucher-card i {
            color: #ff6b8b;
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
                        <a class="nav-link text-white active" href="keranjang.php">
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
        <h2 class="mb-4 text-center fw-bold" style="color: #ff6b8b;">Keranjang Belanja</h2>
        
        <?php if (empty($_SESSION['keranjang'])): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 5rem; color: #ffc2cd;"></i>
                <h4 class="mt-3">Keranjang Anda Kosong</h4>
                <p class="text-muted mb-4">Yuk, belanja produk favoritmu sekarang!</p>
                <a href="index.php" class="btn btn-pink">
                    <i class="bi bi-bag-heart me-2"></i>Lanjutkan Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-container mb-4">
                        <div class="p-4 border-bottom">
                            <h5>Daftar Produk</h5>
                        </div>
                        
                        <form method="post">
                            <?php 
                            $total = 0; 
                            foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                                $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                                $pecah = $ambil->fetch_assoc();
                                $subharga = $pecah['harga_produk'] * $jumlah;
                                $total += $subharga;
                            ?>
                                <div class="cart-item d-flex align-items-center px-4">
                                    <div class="form-check me-3">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                    
                                    <div class="me-3">
                                        <img src="assets/img/<?php echo $pecah['foto_produk']; ?>" class="product-img" alt="<?php echo $pecah['nama_produk']; ?>">
                                    </div>
                                    
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold"><?php echo $pecah['nama_produk']; ?></h6>
                                        <p class="text-muted small mb-2"><?php echo substr($pecah['deskripsi_produk'], 0, 60); ?>...</p>
                                        <div class="d-flex align-items-center">
                                            <div class="quantity-control d-flex align-items-center me-3">
                                                <button class="quantity-btn" type="button" onclick="updateQuantity(<?php echo $id_produk; ?>, -1)">-</button>
                                                <input type="number" min="1" name="jumlah[<?php echo $id_produk; ?>]" id="qty_<?php echo $id_produk; ?>" value="<?php echo $jumlah; ?>" class="quantity-input" readonly>
                                                <button class="quantity-btn" type="button" onclick="updateQuantity(<?php echo $id_produk; ?>, 1)">+</button>
                                            </div>
                                            
                                            <span class="product-price">Rp <?php echo number_format($subharga); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div class="d-flex gap-2">
                                                    <a href="hapuskeranjang.php?id=<?php echo $id_produk; ?>" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                    <?php if (isset($_SESSION['pelanggan'])): ?>
                                                        <a href="wishlist.php?aksi=tambah&id=<?php echo $id_produk; ?>" class="btn btn-outline-pink">
                                                            <i class="bi bi-heart"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="p-4 text-end">
                                <button type="submit" name="update" class="btn btn-outline-pink">
                                    <i class="bi bi-arrow-repeat me-2"></i>Update Keranjang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="summary-card sticky-top">
                        <h5 class="mb-4">Ringkasan Belanja</h5>
                        
                        <div class="voucher-card">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-ticket-perforated fs-3 me-3"></i>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Voucher Diskon</h6>
                                    <p class="text-muted small mb-0">Pakai voucher untuk potongan harga</p>
                                </div>
                                <a href="#" class="btn btn-sm btn-outline-pink">Pilih</a>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Harga (<?php echo count($_SESSION['keranjang']); ?> produk)</span>
                                <span class="fw-bold">Rp <?php echo number_format($total); ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Ongkos Kirim</span>
                                <span class="fw-bold">Rp 15.000</span>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="fw-bold">Total</h5>
                            <h5 class="fw-bold" style="color: #ff6b8b;">Rp <?php echo number_format($total + 15000); ?></h5>
                        </div>
                        
                        <a href="checkout.php" class="btn btn-pink w-100 mb-3">
                            <i class="bi bi-lock me-2"></i>Checkout Sekarang
                        </a>
                        
                        <a href="index.php" class="btn btn-outline-pink w-100">
                            <i class="bi bi-arrow-left me-2"></i>Lanjutkan Belanja
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateQuantity(productId, change) {
            const input = document.getElementById('qty_' + productId);
            let value = parseInt(input.value);
            value += change;
            
            if (value < 1) value = 1;
            input.value = value;
        }
    </script>
</body>
</html>