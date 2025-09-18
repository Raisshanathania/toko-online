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
        $email = cleanInput($_POST['email']);
        
        // Validasi input
        if (empty($email)) {
            $error = "Email harus diisi!";
        } elseif (!validateEmail($email)) {
            $error = "Format email tidak valid!";
        } else {
            // Cek apakah email terdaftar
            $stmt = $koneksi->prepare("SELECT id_pelanggan FROM pelanggan WHERE email_pelanggan = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                // Generate token reset password
                include 'reset_password.php';
                $token = generateResetToken();
                
                // Simpan token ke database
                if (saveResetToken($email, $token, $koneksi)) {
                    // Kirim email (simulasi)
                    $reset_link = "http://localhost/toko%20online/reset_password_pelanggan.php?token=" . $token;
                    $subjek = "Reset Password - Toko Pink";
                    $pesan = "Halo,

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
                    
                    $success = "Link reset password telah dikirim ke email Anda. Silakan periksa email Anda.";
                } else {
                    $error = "Gagal menyimpan token reset password. Silakan coba lagi.";
                }
            } else {
                // Untuk keamanan, tetap tampilkan pesan sukses meskipun email tidak ditemukan
                $success = "Link reset password telah dikirim ke email Anda. Silakan periksa email Anda.";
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
    <title>Lupa Password - Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Lupa Password</h4>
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
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="kirim" class="btn btn-primary">Kirim Link Reset</button>
                            </div>
                        </form>
                        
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