<?php
session_start();
include 'koneksi.php';

// Get category from URL
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$subkategori = isset($_GET['subkategori']) ? $_GET['subkategori'] : '';

// Define category information
$kategori_info = [
    'fashion-wanita' => [
        'nama' => 'Fashion Wanita',
        'deskripsi' => 'Temukan koleksi fashion wanita terlengkap mulai dari baju, celana, kebaya, daster, dress, gaun, mukena, sajadah, hingga sarung.',
        'subkategori' => [
            'baju' => 'Baju',
            'celana' => 'Celana',
            'kebaya' => 'Kebaya',
            'daster' => 'Daster',
            'dress' => 'Dress',
            'gaun' => 'Gaun',
            'mukena' => 'Mukena',
            'sajadah' => 'Sajadah',
            'sarung' => 'Sarung'
        ]
    ],
    'aksesoris' => [
        'nama' => 'Aksesoris',
        'deskripsi' => 'Lengkapi penampilanmu dengan koleksi aksesoris terbaik mulai dari jam tangan, gelang, cincin, kalung, hingga tas.',
        'subkategori' => [
            'jam-tangan' => 'Jam Tangan',
            'gelang' => 'Gelang',
            'cincin' => 'Cincin',
            'kalung' => 'Kalung',
            'tas' => 'Tas'
        ]
    ],
    'kecantikan' => [
        'nama' => 'Kecantikan',
        'deskripsi' => 'Rawat kulitmu dengan rangkaian produk kecantikan terbaik mulai dari moisturizer, sunscreen, facial wash, hingga masker.',
        'subkategori' => [
            'moisturizer' => 'Moisturizer',
            'sunscreen' => 'Sunscreen',
            'facial-wash' => 'Facial Wash',
            'masker' => 'Masker',
            'serum' => 'Serum'
        ]
    ]
];

// Check if category exists
if (!isset($kategori_info[$kategori])) {
    header("Location: index.php");
    exit();
}

$category_data = $kategori_info[$kategori];

// Pagination settings
$limit = 12; // Jumlah produk per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get total records for this category
if ($kategori == 'fashion-wanita') {
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM produk WHERE kategori IN ('baju', 'celana', 'kebaya', 'daster', 'dress', 'gaun', 'mukena', 'sajadah', 'sarung')");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);
    
    // Get products with pagination
    if ($subkategori && array_key_exists($subkategori, $category_data['subkategori'])) {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori = '$subkategori' LIMIT $limit OFFSET $offset");
    } else {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori IN ('baju', 'celana', 'kebaya', 'daster', 'dress', 'gaun', 'mukena', 'sajadah', 'sarung') LIMIT $limit OFFSET $offset");
    }
} else if ($kategori == 'aksesoris') {
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM produk WHERE kategori IN ('jam-tangan', 'gelang', 'cincin', 'kalung', 'tas')");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);
    
    // Get products with pagination
    if ($subkategori && array_key_exists($subkategori, $category_data['subkategori'])) {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori = '$subkategori' LIMIT $limit OFFSET $offset");
    } else {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori IN ('jam-tangan', 'gelang', 'cincin', 'kalung', 'tas') LIMIT $limit OFFSET $offset");
    }
} else if ($kategori == 'kecantikan') {
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM produk WHERE kategori IN ('moisturizer', 'sunscreen', 'facial-wash', 'masker', 'serum')");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);
    
    // Get products with pagination
    if ($subkategori && array_key_exists($subkategori, $category_data['subkategori'])) {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori = '$subkategori' LIMIT $limit OFFSET $offset");
    } else {
        $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori IN ('moisturizer', 'sunscreen', 'facial-wash', 'masker', 'serum') LIMIT $limit OFFSET $offset");
    }
} else {
    // For other categories, show all products for now
    $total_result = $koneksi->query("SELECT COUNT(*) as total FROM produk WHERE kategori IS NOT NULL");
    $total_row = $total_result->fetch_assoc();
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);
    
    // Get products with pagination
    $ambil = $koneksi->query("SELECT * FROM produk WHERE kategori IS NOT NULL LIMIT $limit OFFSET $offset");
}

// Check if we need to show a success message
$show_success = isset($_SESSION['cart_success']) && $_SESSION['cart_success'];
if ($show_success) {
    unset($_SESSION['cart_success']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_data['nama']; ?> - Rumah Fashion</title>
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
        
        .category-header {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .subcategory-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border: 1px solid var(--very-light-pink);
            cursor: pointer;
        }
        
        .subcategory-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        
        .subcategory-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(to bottom right, var(--soft-pink), var(--light-pink));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: white;
            font-size: 20px;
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
        
        .filter-sidebar {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid var(--very-light-pink);
        }
        
        .filter-title {
            border-bottom: 2px solid var(--very-light-pink);
            padding-bottom: 10px;
            margin-bottom: 15px;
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
        <?php if ($show_success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>Produk berhasil ditambahkan ke keranjang!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Category Header -->
        <div class="category-header">
            <div class="row">
                <div class="col-md-8">
                    <h1 class="fw-bold"><?php echo $category_data['nama']; ?></h1>
                    <p class="mb-0"><?php echo $category_data['deskripsi']; ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="keranjang.php" class="btn btn-light btn-lg me-2">
                        <i class="bi bi-cart3 me-2"></i>Keranjang
                    </a>
                    <a href="checkout.php" class="btn btn-light btn-lg">
                        <i class="bi bi-credit-card me-2"></i>Checkout
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="filter-sidebar mb-4">
                    <h5 class="filter-title">Sub Kategori</h5>
                    <div class="list-group">
                        <?php foreach ($category_data['subkategori'] as $key => $nama): ?>
                            <a href="?kategori=<?php echo $kategori; ?>&subkategori=<?php echo $key; ?>" class="list-group-item list-group-item-action">
                                <i class="bi bi-chevron-right me-2"></i><?php echo $nama; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="filter-sidebar">
                    <h5 class="filter-title">Filter Harga</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="harga1">
                        <label class="form-check-label" for="harga1">
                            Dibawah 100.000
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="harga2">
                        <label class="form-check-label" for="harga2">
                            100.000 - 300.000
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="harga3">
                        <label class="form-check-label" for="harga3">
                            300.000 - 500.000
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="harga4">
                        <label class="form-check-label" for="harga4">
                            Diatas 500.000
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Sub Categories -->
                <h4 class="section-title">Jenis <?php echo $category_data['nama']; ?></h4>
                <div class="row mb-4">
                    <?php foreach ($category_data['subkategori'] as $key => $nama): ?>
                        <div class="col-4 col-md-3 mb-4">
                            <div class="subcategory-card text-center p-3">
                                <div class="subcategory-icon">
                                    <i class="bi bi-tags"></i>
                                </div>
                                <h6 class="mb-0"><?php echo $nama; ?></h6>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Products -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="section-title mb-0">Produk <?php echo $category_data['nama']; ?></h4>
                    <div>
                        <select class="form-select form-select-sm">
                            <option>Terbaru</option>
                            <option>Terlaris</option>
                            <option>Harga Terendah</option>
                            <option>Harga Tertinggi</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <?php 
                    while ($perproduk = $ambil->fetch_assoc()): ?>
                        <div class="col-md-4 col-lg-4 mb-4">
                            <div class="product-card h-100">
                                <img src="assets/img/<?php echo $perproduk['foto_produk']; ?>" class="product-img w-100" alt="<?php echo $perproduk['nama_produk']; ?>">
                                <div class="p-3">
                                    <h6><?php echo $perproduk['nama_produk']; ?></h6>
                                    <p class="text-muted small"><?php echo substr($perproduk['deskripsi_produk'], 0, 50); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="product-price">Rp <?php echo number_format($perproduk['harga_produk']); ?></span>
                                        <div class="btn-group" role="group">
                                            <a href="beli.php?id=<?php echo $perproduk['id_produk']; ?>" class="btn btn-pink btn-sm">
                                                <i class="bi bi-cart-plus"></i> Beli
                                            </a>
                                            <a href="keranjang.php" class="btn btn-outline-pink btn-sm">
                                                <i class="bi bi-bag"></i> Keranjang
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <form method="post" action="tambah_keranjang.php" class="d-flex">
                                            <input type="hidden" name="id_produk" value="<?php echo $perproduk['id_produk']; ?>">
                                            <input type="number" name="jumlah" value="1" min="1" max="10" class="form-control form-control-sm me-2" style="width: 80px;">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-plus-circle"></i> Tambah
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?kategori=<?php echo $kategori; ?>&page=<?php echo $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?kategori=<?php echo $kategori; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?kategori=<?php echo $kategori; ?>&page=<?php echo $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>