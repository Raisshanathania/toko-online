<?php
session_start();
include 'koneksi.php';

// Check if user is logged in
if (!isset($_SESSION['pelanggan'])) {
    // Redirect to login page with return URL
    header("Location: login.php?redirect=claim_discount.php");
    exit();
}

$error = '';
$success = '';

// Process discount claim
if (isset($_POST['claim'])) {
    $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
    
    // Get a random available discount
    $stmt = $koneksi->prepare("SELECT * FROM diskon WHERE status='aktif' AND (tanggal_kadaluarsa IS NULL OR tanggal_kadaluarsa >= CURDATE()) ORDER BY RAND() LIMIT 1");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $diskon = $result->fetch_assoc();
        
        // Check if user already claimed this discount
        $stmt2 = $koneksi->prepare("SELECT * FROM user_discount WHERE id_pelanggan=? AND id_diskon=? AND status='tersedia'");
        $stmt2->bind_param("ii", $id_pelanggan, $diskon['id_diskon']);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        
        if ($result2->num_rows == 0) {
            // Assign discount to user
            $stmt3 = $koneksi->prepare("INSERT INTO user_discount (id_pelanggan, id_diskon, kode_diskon, tanggal_kadaluarsa) VALUES (?, ?, ?, ?)");
            $stmt3->bind_param("iiss", $id_pelanggan, $diskon['id_diskon'], $diskon['kode_diskon'], $diskon['tanggal_kadaluarsa']);
            
            if ($stmt3->execute()) {
                $success = "Selamat! Anda telah berhasil mengklaim diskon " . $diskon['nilai_diskon'] . 
                          ($diskon['jenis_diskon'] == 'persentase' ? '%' : ' IDR') . 
                          " dengan kode: <strong>" . $diskon['kode_diskon'] . "</strong>";
            } else {
                $error = "Gagal mengklaim diskon. Silakan coba lagi.";
            }
        } else {
            $existing = $result2->fetch_assoc();
            $success = "Anda sudah memiliki diskon ini: <strong>" . $diskon['kode_diskon'] . "</strong>";
        }
    } else {
        $error = "Maaf, tidak ada diskon yang tersedia saat ini.";
    }
}

// Get user's available discounts
$id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];
$stmt = $koneksi->prepare("SELECT ud.*, d.nilai_diskon, d.jenis_diskon FROM user_discount ud JOIN diskon d ON ud.id_diskon = d.id_diskon WHERE ud.id_pelanggan=? AND ud.status='tersedia'");
$stmt->bind_param("i", $id_pelanggan);
$stmt->execute();
$user_discounts = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klaim Diskon - Rumah Fashion</title>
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
        
        .discount-card {
            background: linear-gradient(135deg, var(--soft-pink), var(--light-pink));
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            color: white;
            transition: transform 0.3s ease;
        }
        
        .discount-card:hover {
            transform: translateY(-10px);
        }
        
        .discount-badge {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 5px 15px;
        }
        
        .claim-btn {
            background: white;
            color: var(--dark-pink);
            border: none;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .claim-btn:hover {
            background: var(--very-light-pink);
            color: var(--dark-pink);
            transform: scale(1.05);
        }
        
        .user-discount-card {
            border-radius: 15px;
            border: 1px solid var(--soft-pink);
            transition: all 0.3s ease;
        }
        
        .user-discount-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-color: var(--dark-pink);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light py-3" style="background: linear-gradient(to right, var(--soft-pink), var(--light-pink));">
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
                            <li><a class="dropdown-item" href="wishlist.php">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="discount-card p-5 text-center mb-5">
                    <h1 class="display-4 fw-bold mb-3">FLASH SALE HARI INI!</h1>
                    <p class="lead mb-4">Dapatkan diskon spesial untuk pembelian Anda berikutnya</p>
                    
                    <form method="post">
                        <button type="submit" name="claim" class="claim-btn btn-lg">
                            <i class="bi bi-lightning-fill me-2"></i>Klaim Diskon Sekarang
                        </button>
                    </form>
                    
                    <p class="mt-4 mb-0"><small>*Syarat dan ketentuan berlaku</small></p>
                </div>
                
                <?php if ($user_discounts->num_rows > 0): ?>
                    <h3 class="mb-4">Diskon Anda</h3>
                    <div class="row">
                        <?php while ($discount = $user_discounts->fetch_assoc()): ?>
                            <div class="col-md-6 mb-4">
                                <div class="user-discount-card p-4 h-100">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="fw-bold text-dark">Diskon <?php echo $discount['nilai_diskon']; ?><?php echo $discount['jenis_diskon'] == 'persentase' ? '%' : ' IDR'; ?></h5>
                                            <p class="mb-1">Kode: <strong><?php echo $discount['kode_diskon']; ?></strong></p>
                                            <?php if ($discount['tanggal_kadaluarsa']): ?>
                                                <p class="mb-0 text-muted small">Berlaku sampai: <?php echo date("d M Y", strtotime($discount['tanggal_kadaluarsa'])); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <span class="discount-badge">
                                            <i class="bi bi-ticket-perforated"></i>
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <button class="btn btn-sm btn-outline-primary" onclick="copyToClipboard('<?php echo $discount['kode_diskon']; ?>', this.closest('.user-discount-card'))">
                            <i class="bi bi-clipboard me-1"></i>Salin Kode
                        </button>
                        <a href="index.php?use_discount=<?php echo $discount['kode_diskon']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-cart me-1"></i>Gunakan
                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyToClipboard(code, element) {
            // Create temporary input element
            const tempInput = document.createElement('input');
            tempInput.value = code;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            
            // Show notification
            const originalHTML = element.innerHTML;
            element.innerHTML = '<div class="text-center"><i class="bi bi-check-circle-fill text-success me-2"></i>Kode disalin: ' + code + '</div>';
            
            // Revert after 2 seconds
            setTimeout(() => {
                element.innerHTML = originalHTML;
            }, 2000);
            
            // Show bootstrap toast notification
            showToast('Kode diskon "' + code + '" telah disalin ke clipboard!');
        }
        
        function showToast(message) {
            // Create toast container if it doesn't exist
            let toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toastContainer';
                toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
                document.body.appendChild(toastContainer);
            }
            
            // Create toast element
            const toastEl = document.createElement('div');
            toastEl.className = 'toast';
            toastEl.setAttribute('role', 'alert');
            toastEl.setAttribute('aria-live', 'assertive');
            toastEl.setAttribute('aria-atomic', 'true');
            
            toastEl.innerHTML = `
                <div class="toast-header">
                    <strong class="me-auto">Diskon</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            `;
            
            toastContainer.appendChild(toastEl);
            
            // Initialize and show toast
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toast.show();
            
            // Remove toast from DOM after it's hidden
            toastEl.addEventListener('hidden.bs.toast', function () {
                toastEl.remove();
            });
        }
    </script>
</body>
</html>