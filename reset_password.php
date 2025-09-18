<?php
// File: reset_password.php

// Fungsi untuk menghasilkan token reset password
function generateResetToken() {
    return bin2hex(random_bytes(50));
}

// Fungsi untuk menyimpan token reset password ke database
function saveResetToken($email, $token, $koneksi) {
    // Hapus token lama untuk email ini
    $koneksi->query("DELETE FROM reset_password WHERE email='$email'");
    
    // Simpan token baru
    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $stmt = $koneksi->prepare("INSERT INTO reset_password (email, token, expiry) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $token, $expiry);
    return $stmt->execute();
}

// Fungsi untuk memvalidasi token reset password
function validateResetToken($token, $koneksi) {
    $stmt = $koneksi->prepare("SELECT * FROM reset_password WHERE token=? AND expiry > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0 ? $result->fetch_assoc() : false;
}

// Fungsi untuk menghapus token reset password setelah digunakan
function deleteResetToken($token, $koneksi) {
    $koneksi->query("DELETE FROM reset_password WHERE token='$token'");
}

// Fungsi untuk mengupdate password
function updatePassword($email, $newPassword, $koneksi, $is_admin = false) {
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    if ($is_admin) {
        $stmt = $koneksi->prepare("UPDATE admin SET password=? WHERE username=?");
        $stmt->bind_param("ss", $hashedPassword, $email);
    } else {
        $stmt = $koneksi->prepare("UPDATE pelanggan SET password_pelanggan=? WHERE email_pelanggan=?");
        $stmt->bind_param("ss", $hashedPassword, $email);
    }
    
    return $stmt->execute();
}
?>