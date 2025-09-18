<?php
session_start();
include 'koneksi.php';
include 'keamanan.php';

// Generate CSRF token
$csrf_token = generateCSRFToken();

$success = '';
$error = '';

// Proses forgot password
if (isset($_POST['kirim'])) {
    // Validasi CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = "Permintaan tidak valid!";
    } else {
        $username = cleanInput($_POST['username']);
        
        // Validasi input
        if (empty($username)) {
            $error = "Username harus diisi!";
        } else {
            // Cek apakah username terdaftar
            $stmt = $koneksi->prepare("SELECT id_admin, email FROM admin WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                $admin = $result->fetch_assoc();
                $email = $admin['email'] ?? 'admin@tokopink.com'; // Email default jika tidak ada
                
                // Generate token reset password
                include 'reset_password.php';
                $token = generateResetToken();
                
                // Simpan token ke database
                if (saveResetToken($username, $token, $koneksi)) {
                    // Kirim email (simulasi)
                    $reset_link = "http://localhost/toko%20online/reset_password_admin.php?token=" . $token;
                    $subjek = "Reset Password Admin - Toko Pink";
                    $pesan = "Halo Admin,

Anda telah meminta reset password di Toko Pink.

Klik link berikut untuk mereset password Anda:
$reset_link

Link ini akan kadaluarsa dalam 1 jam.

Jika Anda tidak meminta reset password, abaikan email ini.

Terima kasih.";
                    
                    // Simulasi pengiriman email
                    $log_entry = date('Y-m-d H:i:s') . " | EMAIL | Kepada: $email | Subjek: $subjek | Pesan: $pesan
";
                    file_put_contents('notifikasi.log', $log_entry, FILE_APPEND | LOCK_EX);
                    
                    $success = "Link reset password telah dikirim ke email admin. Silakan periksa email Anda.";
                } else {
                    $error = "Gagal menyimpan token reset password. Silakan coba lagi.";
                }
            } else {
                // Untuk keamanan, tetap tampilkan pesan sukses meskipun username tidak ditemukan
                $success = "Link reset password telah dikirim ke email admin. Silakan periksa email Anda.";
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
    <title>Lupa Password Admin - Rumah Fashion</title>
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
                        <?php endif; ?>
                        
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            <div class="mb-4">
                                <label for="username" class="form-label fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" placeholder="Masukkan username" required>
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" name="kirim" class="btn btn-login">
                                    <i class="bi bi-send me-2"></i>Kirim Link Reset
                                </button>
                            </div>
                        </form>
                        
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