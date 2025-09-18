<?php
session_start();
include 'koneksi.php';
include 'keamanan.php';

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
    include 'reset_password.php';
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
            include 'reset_password.php';
            $token_data = validateResetToken($token, $koneksi);
            
            if (!$token_data) {
                $error = "Token tidak valid atau sudah kadaluarsa!";
            } else {
                // Update password
                if (updatePassword($token_data['email'], $password, $koneksi)) {
                    // Hapus token
                    deleteResetToken($token, $koneksi);
                    $success = "Password berhasil direset. Silakan login dengan password baru Anda.";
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
    <title>Reset Password - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Reset Password</h4>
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
                            
                            <div class="text-center">
                                <a href="login.php" class="btn btn-primary">Login Sekarang</a>
                            </div>
                        <?php else: ?>
                            <?php if (isset($token_data)): ?>
                                <form method="post">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                        <div class="form-text">Minimal 6 karakter</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password2" class="form-label">Konfirmasi Password</label>
                                        <input type="password" class="form-control" id="password2" name="password2" required>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" name="reset" class="btn btn-primary">Reset Password</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="text-center mt-3">
                            <p class="mb-0"><a href="login.php">Kembali ke Login</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>