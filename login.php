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

$error = '';

// Proses login
if (isset($_POST['login'])) {
    // Validasi CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = "Permintaan tidak valid!";
    } else {
        $email = cleanInput($_POST['email']);
        $password = cleanInput($_POST['password']);
        
        // Validasi input
        if (empty($email) || empty($password)) {
            $error = "Email dan password harus diisi!";
        } elseif (!validateEmail($email)) {
            $error = "Format email tidak valid!";
        } else {
            // Cek di database
            $stmt = $koneksi->prepare("SELECT id_pelanggan, email_pelanggan, password_pelanggan, nama_pelanggan, telepon_pelanggan, alamat_pelanggan FROM pelanggan WHERE email_pelanggan = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                $akun = $result->fetch_assoc();
                
                // Verifikasi password
                if (password_verify($password, $akun['password_pelanggan'])) {
                    // Set session
                    $_SESSION['pelanggan'] = $akun;
                    
                    // Redirect sesuai kondisi
                    if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
                        header("Location: " . $_GET['redirect']);
                    } elseif (isset($_SESSION['keranjang']) && !empty($_SESSION['keranjang'])) {
                        header("Location: checkout.php");
                    } else {
                        header("Location: index.php");
                    }
                    exit();
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Email tidak terdaftar!";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Login Pelanggan</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="login" class="btn btn-primary">Login</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0">Belum punya akun? <a href="daftar.php">Daftar sekarang</a></p>
                            <p class="mb-0"><a href="forgot_password.php">Lupa Password?</a></p>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Demo Account</h6>
                            <p class="mb-0">
                                Email: andi@gmail.com<br>
                                Password: rahasia123
                            </p>
                        </div>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0"><a href="admin_login.php">Login Admin</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>