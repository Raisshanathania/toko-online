<?php
session_start();
include 'koneksi.php';
include 'keamanan.php';

// Generate CSRF token
$csrf_token = generateCSRFToken();

// Redirect jika sudah login
if (isset($_SESSION['pelanggan'])) {
    header("Location: index.php");
    exit();
}

$success = '';
$error = '';

// Proses pendaftaran
if (isset($_POST['daftar'])) {
    // Validasi CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = "Permintaan tidak valid!";
    } else {
        $nama = cleanInput($_POST['nama']);
        $email = cleanInput($_POST['email']);
        $password = cleanInput($_POST['password']);
        $password2 = cleanInput($_POST['password2']);
        $telepon = cleanInput($_POST['telepon']);
        $alamat = cleanInput($_POST['alamat']);
        
        // Validasi input
        if (empty($nama) || empty($email) || empty($password) || empty($telepon) || empty($alamat)) {
            $error = "Semua field harus diisi!";
        } elseif (!validateEmail($email)) {
            $error = "Format email tidak valid!";
        } elseif ($password !== $password2) {
            $error = "Password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } elseif (!validatePhone($telepon)) {
            $error = "Format nomor telepon tidak valid!";
        } else {
            // Cek apakah email sudah digunakan
            $stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE email_pelanggan = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = "Email sudah digunakan!";
            } else {
                // Hash password
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                
                // Simpan ke database
                $stmt = $koneksi->prepare("INSERT INTO pelanggan (email_pelanggan, password_pelanggan, nama_pelanggan, telepon_pelanggan, alamat_pelanggan) VALUES (?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("sssss", $email, $passwordHash, $nama, $telepon, $alamat);
                    
                    if ($stmt->execute()) {
                        $success = "Pendaftaran berhasil! Silakan login.";
                        // Redirect to login with redirect parameter if present
                        if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
                            header("Location: login.php?redirect=" . urlencode($_GET['redirect']));
                            exit();
                        }
                    } else {
                        $error = "Pendaftaran gagal: " . $koneksi->error;
                    }
                    $stmt->close();
                } else {
                    $error = "Pendaftaran gagal: " . $koneksi->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Daftar Pelanggan</h4>
                    </div>
                    <div class="card-body">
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
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>
                            <div class="mb-3">
                                <label for="password2" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password2" name="password2" required>
                            </div>
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="daftar" class="btn btn-primary">Daftar</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0">Sudah punya akun? <a href="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">Login sekarang</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>