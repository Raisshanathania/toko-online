<?php
session_start();
include '../koneksi.php';
include '../keamanan.php';

// Generate CSRF token
$csrf_token = generateCSRFToken();

$error = '';
$success = '';

// Cek token dari URL
if (!isset($_GET['token'])) {
    $error = "Token tidak valid!";
} else {
    $token = $_GET['token'];
    
    // Validasi token
    include '../reset_password.php';
    $token_data = validateResetToken($token, $koneksi);
    
    if (!$token_data) {
        $error = "Token tidak valid atau sudah kadaluarsa!";
    }
}

// Proses reset password
if (isset($_POST['reset'])) {
    // Validasi CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = "Permintaan tidak valid!";
    } else {
        $password = cleanInput($_POST['password']);
        $password2 = cleanInput($_POST['password2']);
        $token = cleanInput($_POST['token']);
        
        // Validasi input
        if (empty($password) || empty($password2)) {
            $error = "Password harus diisi!";
        } elseif ($password !== $password2) {
            $error = "Password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            // Validasi token lagi
            include '../reset_password.php';
            $token_data = validateResetToken($token, $koneksi);
            
            if (!$token_data) {
                $error = "Token tidak valid atau sudah kadaluarsa!";
            } else {
                // Update password (untuk admin, email disimpan di token_data['email'] yang sebenarnya adalah username)
                if (updatePassword($token_data['email'], $password, $koneksi, true)) {
                    // Hapus token
                    deleteResetToken($token, $koneksi);
                    $success = "Password admin berhasil direset. Silakan login dengan password baru Anda.";
                } else {
                    $error = "Gagal mereset password. Silakan coba lagi.";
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
    <title>Reset Password Admin - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --soft-pink: #ffc2cd;
            --light-pink: #ffdae3;
            --dark-pink: #ff8fab;
            --very-light-pink: #fff0f5;
            --accent-pink: #ffafcc;
        }
        
        body {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .form-control {
            border-radius: 30px;
            padding: 12px 20px;
        }
        
        .btn-login {
            background: linear-gradient(to right, var(--soft-pink), var(--dark-pink));
            border: none;
            color: white;
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
        }
        
        .btn-login:hover {
            background: linear-gradient(to right, var(--dark-pink), var(--soft-pink));
            color: white;
        }
        
        .input-group-text {
            background: var(--very-light-pink);
            border-radius: 30px 0 0 30px;
            border: 1px solid #ced4da;
            border-right: none;
        }
        
        .form-control {
            border-radius: 0 30px 30px 0;
            border-left: none;
        }
    </style>
</head>
<body>
    <div class="container h-100">
        <div class="row h-100 d-flex align-items-center justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-container">
                    <div class="login-header">
                        <i class="bi bi-shield-lock fs-1 mb-3"></i>
                        <h3>Reset Password Admin</h3>
                        <p class="mb-0">Rumah Fashion</p>
                    </div>
                    
                    <div class="p-4">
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
                            
                            <div class="text-center">
                                <a href="admin_login.php" class="btn btn-login">Login Sekarang</a>
                            </div>
                        <?php else: ?>
                            <?php if (isset($token_data)): ?>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-bold">Password Baru</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password baru" required>
                                        </div>
                                        <div class="form-text">Minimal 6 karakter</div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="password2" class="form-label fw-bold">Konfirmasi Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                            <input type="password" class="form-control" id="password2" name="password2" placeholder="Konfirmasi password baru" required>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid mb-3">
                                        <button type="submit" name="reset" class="btn btn-login">
                                            <i class="bi bi-arrow-repeat me-2"></i>Reset Password
                                        </button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">
                                <a href="admin_login.php">Kembali ke Login Admin</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>