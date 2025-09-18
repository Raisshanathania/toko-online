<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    echo "<script>location='login.php';</script>";
    exit();
}

// Get user data
$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
$ambil = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
$pecah = $ambil->fetch_assoc();

$error = '';
$success = '';

// Process profile update
if (isset($_POST['simpan'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $alamat = trim($_POST['alamat']);
    
    // Validate input
    if (empty($nama) || empty($email) || empty($telepon) || empty($alamat)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Check if email is already used by another user
        $stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE email_pelanggan = ? AND id_pelanggan != ?");
        $stmt->bind_param("si", $email, $id_pelanggan);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Email sudah digunakan oleh pengguna lain!";
        } else {
            // Update profile
            $stmt = $koneksi->prepare("UPDATE pelanggan SET nama_pelanggan=?, email_pelanggan=?, telepon_pelanggan=?, alamat_pelanggan=? WHERE id_pelanggan=?");
            if ($stmt) {
                $stmt->bind_param("ssssi", $nama, $email, $telepon, $alamat, $id_pelanggan);
                
                if ($stmt->execute()) {
                    // Update session data
                    $_SESSION['pelanggan']['nama_pelanggan'] = $nama;
                    $_SESSION['pelanggan']['email_pelanggan'] = $email;
                    $_SESSION['pelanggan']['telepon_pelanggan'] = $telepon;
                    $_SESSION['pelanggan']['alamat_pelanggan'] = $alamat;
                    
                    $success = "Profil berhasil diperbarui!";
                    
                    // Refresh data
                    $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
                    $pecah = $ambil->fetch_assoc();
                } else {
                    $error = "Gagal memperbarui profil: " . $koneksi->error;
                }
                $stmt->close();
            } else {
                $error = "Gagal memperbarui profil: " . $koneksi->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Rumah Fashion</title>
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
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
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
        <h2 class="mb-4 fw-bold" style="color: #ff6b8b;">Profil Saya</h2>
        
        <div class="row">
            <div class="col-lg-3">
                <div class="sidebar">
                    <a href="dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="riwayat.php">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Pesanan
                    </a>
                    <a href="profil.php" class="active">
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
                    <h4 class="mb-4"><i class="bi bi-person-circle me-2"></i>Informasi Profil</h4>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo isset($pecah['nama_pelanggan']) ? htmlspecialchars($pecah['nama_pelanggan']) : ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($pecah['email_pelanggan']) ? htmlspecialchars($pecah['email_pelanggan']) : ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo isset($pecah['telepon_pelanggan']) ? htmlspecialchars($pecah['telepon_pelanggan']) : ''; ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="4" required><?php echo isset($pecah['alamat_pelanggan']) ? htmlspecialchars($pecah['alamat_pelanggan']) : ''; ?></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="simpan" class="btn btn-pink">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>