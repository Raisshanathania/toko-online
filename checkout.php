<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>alert('Silakan login terlebih dahulu');</script>";
    echo "<script>location='login.php';</script>";
    exit();
}

// Check if cart is empty
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang belanja kosong');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}

// Handle discount removal
if (isset($_GET['remove_discount']) && $_GET['remove_discount'] == 1) {
    unset($_SESSION['discount_code']);
    header("Location: checkout.php?step=1");
    exit();
}

// Handle discount application
if (isset($_POST['apply_discount']) && !empty($_POST['discount_code'])) {
    $discount_code = trim($_POST['discount_code']);
    
    // Check if discount code is valid
    $stmt = $koneksi->prepare("SELECT d.*, ud.id as user_discount_id FROM diskon d JOIN user_discount ud ON d.id_diskon = ud.id_diskon WHERE d.kode_diskon = ? AND ud.id_pelanggan = ? AND ud.status = 'tersedia'");
    $stmt->bind_param("si", $discount_code, $_SESSION['pelanggan']['id_pelanggan']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Valid discount
        $_SESSION['discount_code'] = $discount_code;
    } else {
        // Invalid discount
        echo "<script>alert('Kode diskon tidak valid atau sudah digunakan');</script>";
    }
}

// Get step from URL or default to 1
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Process step 1 (address)
if ($step == 1 && isset($_POST['simpan_alamat'])) {
    $_SESSION['alamat_pengiriman'] = $_POST['alamat'];
    $_SESSION['telepon_penerima'] = $_POST['telepon'];
    $_SESSION['nama_penerima'] = $_POST['nama'];
    header("Location: checkout.php?step=2");
    exit();
}

// Process step 2 (shipping)
if ($step == 2 && isset($_POST['simpan_pengiriman'])) {
    $_SESSION['metode_pengiriman'] = $_POST['pengiriman'];
    header("Location: checkout.php?step=3");
    exit();
}

// Process step 3 (payment)
if ($step == 3 && isset($_POST['simpan_pembayaran'])) {
    $_SESSION['metode_pembayaran'] = $_POST['pembayaran'];
    header("Location: checkout.php?step=4");
    exit();
}

// Process final step (confirmation)
if ($step == 4 && isset($_POST['konfirmasi_pesanan'])) {
    $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
    $alamat_pengiriman = $_SESSION['alamat_pengiriman'];
    $tanggal_pembelian = date("Y-m-d");
    
    // Calculate total
    $total = 0;
    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
        $pecah = $ambil->fetch_assoc();
        $subharga = $pecah['harga_produk'] * $jumlah;
        $total += $subharga;
    }
    
    // Add shipping cost
    $total += 15000;
    
    // Apply discount if available
    $discount_amount = 0;
    $discount_code = '';
    if (isset($_SESSION['discount_code']) && !empty($_SESSION['discount_code'])) {
        // Get discount details
        $stmt = $koneksi->prepare("SELECT d.*, ud.id as user_discount_id FROM diskon d JOIN user_discount ud ON d.id_diskon = ud.id_diskon WHERE d.kode_diskon = ? AND ud.id_pelanggan = ? AND ud.status = 'tersedia'");
        $stmt->bind_param("si", $_SESSION['discount_code'], $id_pelanggan);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $discount = $result->fetch_assoc();
            $discount_code = $discount['kode_diskon'];
            
            if ($discount['jenis_diskon'] == 'persentase') {
                $discount_amount = $total * ($discount['nilai_diskon'] / 100);
            } else {
                $discount_amount = $discount['nilai_diskon'];
            }
            
            // Ensure discount doesn't exceed total
            $discount_amount = min($discount_amount, $total);
            
            // Subtract discount from total
            $total -= $discount_amount;
            
            // Mark discount as used
            $stmt2 = $koneksi->prepare("UPDATE user_discount SET status = 'digunakan' WHERE id = ?");
            $stmt2->bind_param("i", $discount['user_discount_id']);
            $stmt2->execute();
        }
    }
    
    // Save to pembelian table
    $koneksi->query("INSERT INTO pembelian (id_pelanggan, tanggal_pembelian, total_pembelian, alamat_pengiriman, diskon, kode_diskon) 
                    VALUES ('$id_pelanggan', '$tanggal_pembelian', '$total', '$alamat_pengiriman', '$discount_amount', '$discount_code')");
    
    // Get last inserted ID
    $id_pembelian_baru = $koneksi->insert_id;
    
    // Save to pembelian_produk table
    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
        $pecah = $ambil->fetch_assoc();
        $harga = $pecah['harga_produk'];
        
        $koneksi->query("INSERT INTO pembelian_produk (id_pembelian, id_produk, jumlah, harga) 
                        VALUES ('$id_pembelian_baru', '$id_produk', '$jumlah', '$harga')");
    }
    
    // Kirim notifikasi email
    include 'notifikasi.php';
    include 'email_config.php';
    kirimNotifikasiKonfirmasiPesanan($id_pembelian_baru, $_SESSION['pelanggan']['email_pelanggan'], $_SESSION['pelanggan']['nama_pelanggan'], $total);
    
    // Clear cart and discount
    unset($_SESSION['keranjang']);
    unset($_SESSION['discount_code']);
    
    // Redirect to success page
    header("Location: sukses.php?id=$id_pembelian_baru");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Rumah Fashion</title>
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
        
        .checkout-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .step-indicator:before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 3px;
            background: #eee;
            z-index: 1;
        }
        
        .step {
            position: relative;
            z-index: 2;
            text-align: center;
            flex: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        
        .step.active .step-number {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            color: white;
        }
        
        .step.completed .step-number {
            background: #4CAF50;
            color: white;
        }
        
        .step-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .step.active .step-label {
            color: var(--dark-pink);
            font-weight: 600;
        }
        
        .checkout-card {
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
        
        .shipping-option, .payment-option {
            border: 2px solid #eee;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .shipping-option:hover, .payment-option:hover {
            border-color: var(--soft-pink);
            background-color: #fff8f9;
        }
        
        .shipping-option.selected, .payment-option.selected {
            border-color: var(--soft-pink);
            background-color: #fff8f9;
            box-shadow: 0 0 0 3px rgba(255, 175, 204, 0.3);
        }
        
        .summary-card {
            background: linear-gradient(to bottom right, #fff0f5, #ffe6f0);
            border-radius: 15px;
            padding: 25px;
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
        <h2 class="mb-4 text-center fw-bold" style="color: #ff6b8b;">Checkout</h2>
        
        <!-- Step Indicator -->
        <div class="checkout-container p-4 mb-4">
            <div class="step-indicator">
                <div class="step <?php echo ($step >= 1) ? 'active' : ''; ?> <?php echo ($step > 1) ? 'completed' : ''; ?>">
                    <div class="step-number">1</div>
                    <div class="step-label">Alamat</div>
                </div>
                <div class="step <?php echo ($step >= 2) ? 'active' : ''; ?> <?php echo ($step > 2) ? 'completed' : ''; ?>">
                    <div class="step-number">2</div>
                    <div class="step-label">Pengiriman</div>
                </div>
                <div class="step <?php echo ($step >= 3) ? 'active' : ''; ?> <?php echo ($step > 3) ? 'completed' : ''; ?>">
                    <div class="step-number">3</div>
                    <div class="step-label">Pembayaran</div>
                </div>
                <div class="step <?php echo ($step >= 4) ? 'active' : ''; ?>">
                    <div class="step-number">4</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <?php if ($step == 1): ?>
                    <!-- Step 1: Address -->
                    <div class="checkout-container">
                        <div class="p-4 border-bottom">
                            <h5><i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman</h5>
                        </div>
                        <div class="p-4">
                            <form method="post">
                                <div class="mb-3">
                                    <label class="form-label">Nama Penerima</label>
                                    <input type="text" class="form-control" name="nama" value="<?php echo $_SESSION['pelanggan']['nama_pelanggan']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" class="form-control" name="telepon" value="<?php echo $_SESSION['pelanggan']['telepon_pelanggan']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat" rows="3" required><?php echo $_SESSION['pelanggan']['alamat_pelanggan']; ?></textarea>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="keranjang.php" class="btn btn-outline-pink">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" name="simpan_alamat" class="btn btn-pink">
                                        Lanjut ke Pengiriman <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php elseif ($step == 2): ?>
                    <!-- Step 2: Shipping -->
                    <div class="checkout-container">
                        <div class="p-4 border-bottom">
                            <h5><i class="bi bi-truck me-2"></i>Metode Pengiriman</h5>
                        </div>
                        <div class="p-4">
                            <form method="post">
                                <div class="shipping-option selected" onclick="selectShipping('reguler')">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="bi bi-truck fs-3" style="color: #ff6b8b;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Pengiriman Reguler</h6>
                                            <p class="text-muted small mb-2">Estimasi 2-3 hari kerja</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold">Rp 15.000</span>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="pengiriman" value="reguler" checked>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="shipping-option" onclick="selectShipping('express')">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="bi bi-lightning-fill fs-3" style="color: #ff6b8b;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Pengiriman Express</h6>
                                            <p class="text-muted small mb-2">Estimasi 1 hari kerja</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold">Rp 25.000</span>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="pengiriman" value="express">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="checkout.php?step=1" class="btn btn-outline-pink">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" name="simpan_pengiriman" class="btn btn-pink">
                                        Lanjut ke Pembayaran <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php elseif ($step == 3): ?>
                    <!-- Step 3: Payment -->
                    <div class="checkout-container">
                        <div class="p-4 border-bottom">
                            <h5><i class="bi bi-credit-card me-2"></i>Metode Pembayaran</h5>
                        </div>
                        <div class="p-4">
                            <form method="post">
                                <div class="payment-option selected" onclick="selectPayment('transfer')">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="bi bi-bank fs-3" style="color: #ff6b8b;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Transfer Bank</h6>
                                            <p class="text-muted small mb-2">BCA, BNI, BRI, Mandiri</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="pembayaran" value="transfer" checked>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="payment-option" onclick="selectPayment('cod')">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="bi bi-cash-stack fs-3" style="color: #ff6b8b;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">Bayar di Tempat (COD)</h6>
                                            <p class="text-muted small mb-2">Bayar saat barang diterima</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="pembayaran" value="cod">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="payment-option" onclick="selectPayment('ewallet')">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="bi bi-wallet2 fs-3" style="color: #ff6b8b;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">E-Wallet</h6>
                                            <p class="text-muted small mb-2">OVO, GoPay, Dana, LinkAja</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="pembayaran" value="ewallet">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="checkout.php?step=2" class="btn btn-outline-pink">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" name="simpan_pembayaran" class="btn btn-pink">
                                        Lanjut ke Konfirmasi <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php elseif ($step == 4): ?>
                    <!-- Step 4: Confirmation -->
                    <div class="checkout-container">
                        <div class="p-4 border-bottom">
                            <h5><i class="bi bi-check-circle me-2"></i>Konfirmasi Pesanan</h5>
                        </div>
                        <div class="p-4">
                            <form method="post">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="checkout-card">
                                            <h6 class="mb-3"><i class="bi bi-geo-alt me-2"></i>Alamat Pengiriman</h6>
                                            <p class="mb-1"><strong><?php echo $_SESSION['nama_penerima']; ?></strong></p>
                                            <p class="mb-1"><?php echo $_SESSION['telepon_penerima']; ?></p>
                                            <p class="mb-0"><?php echo $_SESSION['alamat_pengiriman']; ?></p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="checkout-card">
                                            <h6 class="mb-3"><i class="bi bi-truck me-2"></i>Pengiriman & Pembayaran</h6>
                                            <p class="mb-1"><strong><?php echo isset($_SESSION['metode_pengiriman']) ? ($_SESSION['metode_pengiriman'] == 'reguler' ? 'Pengiriman Reguler' : 'Pengiriman Express') : 'Pengiriman Reguler'; ?></strong></p>
                                            <p class="mb-1">Estimasi 2-3 hari kerja</p>
                                            <p class="mb-0"><strong><?php echo isset($_SESSION['metode_pembayaran']) ? ($_SESSION['metode_pembayaran'] == 'transfer' ? 'Transfer Bank' : ($_SESSION['metode_pembayaran'] == 'cod' ? 'Bayar di Tempat' : 'E-Wallet')) : 'Transfer Bank'; ?></strong></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="checkout-card">
                                    <h6 class="mb-3"><i class="bi bi-bag me-2"></i>Produk yang Dipesan</h6>
                                    <?php 
                                    $total = 0;
                                    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                                        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                                        $pecah = $ambil->fetch_assoc();
                                        $subharga = $pecah['harga_produk'] * $jumlah;
                                        $total += $subharga;
                                    ?>
                                        <div class="d-flex mb-3">
                                            <img src="assets/img/<?php echo $pecah['foto_produk']; ?>" class="product-img me-3" alt="<?php echo $pecah['nama_produk']; ?>">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1"><?php echo $pecah['nama_produk']; ?></h6>
                                                <p class="text-muted small mb-2"><?php echo substr($pecah['deskripsi_produk'], 0, 50); ?>...</p>
                                                <div class="d-flex justify-content-between">
                                                    <span><?php echo $jumlah; ?> x Rp <?php echo number_format($pecah['harga_produk']); ?></span>
                                                    <span class="product-price">Rp <?php echo number_format($subharga); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <hr>
                                    
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Harga</span>
                                        <span>Rp <?php echo number_format($total); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Ongkos Kirim</span>
                                        <span>Rp <?php echo number_format(15000); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total Pembayaran</span>
                                        <span style="color: #ff6b8b;">Rp <?php echo number_format($total + 15000); ?></span>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-4">
                                    <a href="checkout.php?step=3" class="btn btn-outline-pink">
                                        <i class="bi bi-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" name="konfirmasi_pesanan" class="btn btn-pink">
                                        Bayar Sekarang <i class="bi bi-lock ms-2"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <div class="summary-card sticky-top">
                    <h5 class="mb-4">Ringkasan Pesanan</h5>
                    
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                        $ambil = $koneksi->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                        $pecah = $ambil->fetch_assoc();
                        $subharga = $pecah['harga_produk'] * $jumlah;
                        $total += $subharga;
                    ?>
                        <div class="d-flex mb-3">
                            <img src="assets/img/<?php echo $pecah['foto_produk']; ?>" class="product-img me-3" alt="<?php echo $pecah['nama_produk']; ?>" style="width: 60px; height: 60px;">
                            <div class="flex-grow-1">
                                <h6 class="mb-0"><?php echo $pecah['nama_produk']; ?></h6>
                                <p class="text-muted small mb-1"><?php echo $jumlah; ?> x Rp <?php echo number_format($pecah['harga_produk']); ?></p>
                                <p class="mb-0 product-price">Rp <?php echo number_format($subharga); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Harga</span>
                        <span>Rp <?php echo number_format($total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkos Kirim</span>
                        <span>Rp <?php echo number_format(15000); ?></span>
                    </div>
                    
                    <!-- Discount Section -->
                    <?php 
                    $discount_amount = 0;
                    $discount_code = '';
                    if (isset($_SESSION['discount_code']) && !empty($_SESSION['discount_code'])):
                        // Get discount details
                        $stmt = $koneksi->prepare("SELECT * FROM diskon WHERE kode_diskon = ?");
                        $stmt->bind_param("s", $_SESSION['discount_code']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0):
                            $discount = $result->fetch_assoc();
                            $discount_code = $discount['kode_diskon'];
                            
                            if ($discount['jenis_diskon'] == 'persentase') {
                                $discount_amount = $total * ($discount['nilai_diskon'] / 100);
                            } else {
                                $discount_amount = $discount['nilai_diskon'];
                            }
                            
                            // Ensure discount doesn't exceed total
                            $discount_amount = min($discount_amount, $total);
                        endif;
                    endif;
                    
                    if ($discount_amount > 0):
                    ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Diskon (<?php echo $discount_code; ?>)</span>
                        <span>-Rp <?php echo number_format($discount_amount); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total Pembayaran</span>
                        <span style="color: #ff6b8b;">Rp <?php echo number_format($total + 15000 - $discount_amount); ?></span>
                    </div>
                    
                    <!-- Discount Code Input -->
                    <div class="mt-4">
                        <form method="post" class="d-flex">
                            <input type="text" class="form-control me-2" name="discount_code" placeholder="Masukkan kode diskon" 
                                   value="<?php echo isset($_SESSION['discount_code']) ? $_SESSION['discount_code'] : ''; ?>">
                            <button type="submit" name="apply_discount" class="btn btn-sm btn-outline-pink">Terapkan</button>
                        </form>
                        <?php if (isset($_SESSION['discount_code']) && !empty($_SESSION['discount_code'])): ?>
                            <small class="text-success mt-2 d-block">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Diskon <?php echo $discount_code; ?> diterapkan!
                                <a href="?remove_discount=1" class="text-danger ms-2">
                                    <i class="bi bi-x-circle"></i> Hapus
                                </a>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectShipping(method) {
            document.querySelectorAll('.shipping-option').forEach(el => {
                el.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            document.querySelector(`input[value="${method}"]`).checked = true;
        }
        
        function selectPayment(method) {
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            document.querySelector(`input[value="${method}"]`).checked = true;
        }
    </script>
</body>
</html>