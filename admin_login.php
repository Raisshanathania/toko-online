<?php
session_start();
include 'koneksi.php';
include 'keamanan.php';

// Generate CSRF token
$csrf_token = generateCSRFToken();

// If admin is already logged in, redirect to admin dashboard
if (isset($_SESSION['admin'])) {
    echo "<script>location='admin/index.php';</script>";
    exit();
}

$error = '';

// Process admin login
if (isset($_POST['login'])) {
    // Validasi CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = "Permintaan tidak valid!";
    } else {
        $username = cleanInput($_POST['username']);
        $password = cleanInput($_POST['password']);
        
        // Validate input
        if (empty($username) || empty($password)) {
            $error = "Username dan password harus diisi!";
        } else {
            // Check in database
            $stmt = $koneksi->prepare("SELECT id_admin, username, password, nama_lengkap FROM admin WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                // Account found
                $akun = $result->fetch_assoc();
                // Verify password
                if (password_verify($password, $akun['password'])) {
                    // Set session
                    $_SESSION['admin'] = $akun;
                    echo "<script>alert('Login sukses');</script>";
                    echo "<script>location='admin/index.php';</script>";
                    exit();
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Username tidak terdaftar!";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Rumah Fashion</title>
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
                        <h3>Admin Panel</h3>
                        <p class="mb-0">Rumah Fashion</p>
                    </div>
                    
                    <div class="p-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($error); ?>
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
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" name="login" class="btn btn-login">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">
                                <i class="bi bi-info-circle me-1"></i>Untuk akses admin panel
                            </p>
                            <p class="text-muted small mb-0">
                                <a href="admin/forgot_password_admin.php">Lupa Password Admin?</a>
                            </p>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <h6 class="alert-heading"><i class="bi bi-key me-2"></i>Kredensial Demo</h6>
                            <p class="mb-0">
                                <strong>Username:</strong> admin<br>
                                <strong>Password:</strong> admin123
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